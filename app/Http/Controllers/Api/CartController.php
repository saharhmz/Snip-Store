<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\CartItem;
use App\Models\Log;
use App\Models\Order;
use App\Models\Snippet;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CartController extends Controller
{
    public function add(Request $request, Snippet $snippet)
    {
        $user = $request->user();

        $cart = $user->cart()->firstOrCreate([
            'user_id' => $user->id
        ]);

        $exists = $cart->items()->where('snippet_id', $snippet->id)->exists();

        $orders = Order::where('user_id', $user->id)->where('status', 'completed')->get();

        $has_purchased = false;
        foreach ($orders as $order) {
            if ($order->items()->where('snippet_id', $snippet->id)->exists()) {
                $has_purchased = true;
                break;
            }
        }

        if ($exists) {
            return response()->json([
                'message' => 'این آیتم قبلا به سبد خرید اضافه شده است.'
            ], Response::HTTP_BAD_REQUEST);
        }

        if ($has_purchased) {
            return response()->json([
                'message' => 'این آیتم قبلا توسط شما خریداری شده است.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $cart->items()->create([
            'snippet_id' => $snippet->id
        ]);

        $cart->increment('total_price', $snippet->price);

        Log::create([
            'user_id' => $user->id,
            'event' => 'افزودن آیتم به سبد خرید.',
            'payload' => json_encode(['snippet_id' => $snippet->id, 'snippet_title' => $snippet->title,
                'total_price' => $cart->total_price]),
            'status' => 'success',
        ]);


        return response()->json([
            'message' => 'آیتم با موفقیت به سبد خرید اضافه شد.',
            'cart' => new CartResource($cart->load(['items.snippet.category',
                'items.snippet.language', 'items.snippet.tags', 'user']))
        ]);
    }

    public function show()
    {
        $user = auth()->user();

        $cart = $user->cart()->firstOrCreate([
            'user_id' => $user->id
        ]);

        return response()->json([
            'data' => [
                'cart' => new CartResource($cart->load(['items.snippet.category',
                    'items.snippet.language', 'items.snippet.tags', 'user']))
            ]
        ]);
    }

    public function removeItem(Request $request, CartItem $item)
    {
        $user = auth()->user();

        if ($item->cart->user_id != $user->id) {
            return response()->json([
                'data' => [
                    'message' => 'شما اجازه ی دسترسی به این سبد خرید را ندارید'
                ]
            ], Response::HTTP_FORBIDDEN);
        }

        $cart = $item->cart;

        $item->delete();


        $cart->total_price = $cart->items->sum(function ($cartItem) {
            return $cartItem->snippet->price;
        });
        $cart->save();

        Log::create([
            'user_id' => $user->id,
            'event' => 'حذف آیتم از سبد خرید.',
            'payload' => json_encode(['item_id' => $item->id, 'snippet_title' => $item->snippet->title,
                'total_price' => $cart->total_price]),
            'status' => 'success',
        ]);

        return response()->json([
            'data' => [
                'message' => 'آیتم با موفقیت از سبد خرید شما حذف شد.',
                'cart' => new CartResource($cart->load(['items.snippet.category',
                    'items.snippet.language', 'items.snippet.tags', 'user']))
            ]
        ]);

    }


}
