<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\UserResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pending_orders = $user->orders()->where('status', 'pending')->get();
        $completed_orders = $user->orders()->where('status', 'completed')->get();

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'pending_orders' => OrderResource::collection($pending_orders->load('items.snippet')),
                'completed_orders' => OrderResource::collection($completed_orders->load('items.snippet')),
            ]
        ]);
    }

    public function show(Request $request, Order $order)
    {
        if ($order->user->id !== auth()->user()->id) {
            return response()->json([
                'data' => [
                    'message' => 'شما اجازه ی دسترسی به این سفارش را ندارید.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }
        return response()->json([
            'data' => [
                'order' => new OrderResource($order->load(['user', 'items.snippet', 'items.snippet.tags', 'items.snippet.language', 'items.snippet.category'])),
            ]
        ]);
    }
}
