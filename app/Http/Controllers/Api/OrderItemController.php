<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderItemResource;
use App\Http\Resources\UserResource;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrderItemController extends Controller
{
    public function show(Request $request, Order $order, OrderItem $item)
    {
        $user = auth()->user();
        if ($order->user_id !== $user->id) {
            return response()->json([
                'data' => [
                    'message' => 'شما اجازه ی دسترسی به این سفارش را ندارید.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        if ($item->order_id !== $order->id) {
            return response()->json([
                'data' => [
                    'message' => 'این آیتم مربوط به سفارش مدنظر نیست.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'item' => new OrderItemResource($item->load('snippet.tags', 'snippet.category', 'snippet.language')),
            ]
        ]);
    }
}
