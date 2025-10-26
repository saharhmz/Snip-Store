<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function initiate(Request $request)
    {
        $user = auth()->user();
        $cart = $user->cart()->with('items.snippet')->firstOrFail();

        if ($cart->items->isEmpty()) {
            return response()->json([
                'data' => [
                    'message' => 'سبد خرید شما خالی است.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $amount = (int)round($cart->total_price);

        $order = DB::transaction(function () use ($user, $cart, $amount) {
            $order = $user->orders()->create([
                'status' => 'pending',
                'total_price' => $amount,
                'gateway' => 'zarinpal'
            ]);

            foreach ($cart->items as $cartItem) {
                $order->items()->create([
                    'snippet_id' => $cartItem->snippet->id,
                ]);
            }

            $cart->items()->delete();
            $cart->delete();

            return $order;
        });


        $merchant_id = config('services.zarinpal.merchant_id');
        $sandbox = config('services.zarinpal.sandbox', false);
        $callback_url = 'http://localhost:8000/api/orders/' . $order->id . '/payment/verify';

        $response = Http::post('https://sandbox.zarinpal.com/pg/v4/payment/request.json', [
            'merchant_id' => $merchant_id,
            'amount' => $amount,
            'description' => 'خرید از فروشگاه Snip Store',
            'callback_url' => $callback_url,
        ]);

        $body = $response->json();

        Log::create([
            'user_id' => $user->id,
            'event' => 'درخواست پرداخت',
            'payload' => json_encode($body),
            'status' => $body['data']['code'] ?? 'error',
        ]);

        if (!isset($body['data']['authority']) || $body['data']['code'] != 100) {
            return response()->json([
                'data' => [
                    'message' => 'خطا در ارتباط با درگاه پرداخت'
                ]
            ], 500);
        }

        $url = "https://sandbox.zarinpal.com/pg/StartPay/" . $body['data']['authority'];

        return response()->json([
            'message' => 'در حال انتقال به درگاه پرداخت',
            'payment_url' => $url,
            'order' => new OrderResource($order->load(['items.snippet.category',
                'items.snippet.language', 'items.snippet.tags', 'user'])),
        ]);
    }

    public function verify(Request $request, Order $order)
    {
        $authority = $request->query('Authority');
        $status = $request->query('Status');

        if ($status !== 'OK') {
            Log::create([
                'user_id' => $order->user_id,
                'event' => "لغو پرداخت سفارشی با آیدی $order->id توسط کاربر ",
                'payload' => json_encode(['authority' => $authority]),
                'status' => 'canceled',
            ]);

            $order->delete();
            return response()->json([
                'data' => [
                    'message' => 'پرداخت لغو شد.'
                ]
            ]);
        }

        if ($order->status != 'pending') {
            return response()->json([
                'data' => [
                    'message' => 'سفارش شما قبلا تکمیل شده است.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $amount = (int)$order->total_price;

        $response = Http::post('https://sandbox.zarinpal.com/pg/v4/payment/verify.json', [
            'merchant_id' => config('services.zarinpal.merchant_id'),
            'authority' => $authority,
            'amount' => $amount,
        ]);


        $body = $response->json();

        Log::create([
            'user_id' => $order->user_id,
            'event' => " سفارشی با آیدی $order->id تکمیل شد. ",
            'payload' => json_encode($body),
            'status' => $body['data']['code'] ?? 'error',
        ]);

        if (!isset($body['data']['code']) || $body['data']['code'] != 100) {
            Log::create([
                'user_id' => $order->user_id,
                'event' => " پرداخت ناموفق سفارشی با آیدی $order->id ",
                'payload' => json_encode($body),
                'status' => 'failed',
            ]);

            return response()->json([
                'data' => [
                    'message' => 'پرداخت ناموفق بود'
                ]
            ], 500);
        }

        $order->update([
            'status' => 'completed',
            'paid_at' => now()
        ]);

        return response()->json([
            'message' => 'پرداخت موفق بود',
            'ref_id' => $body['data']['ref_id'],
            'invoice' => [
                'order' => new OrderResource($order->load(['items.snippet.category',
                    'items.snippet.language', 'items.snippet.tags', 'user'])),
            ]
        ]);
    }
}
