<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Log;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $orders = $user->orders()->where('status', 'completed')
            ->with(['items.snippet.category',
                'items.snippet.language', 'items.snippet.tags'])->latest()->get();

        $purchased_snippets = collect();

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $purchased_snippets->push($item->snippet);
            }
        }
        $purchased_snippets = $purchased_snippets->unique('id')->values();

        $download_links = [];

        foreach ($purchased_snippets as $snippet) {
            $download_links[] = [
                'id' => $snippet->id,
                'title' => $snippet->title,
                'download_link' => route('snippets.download', $snippet),
            ];
        }

        $favorites = $user->favorites()->with(['snippet.category', 'snippet.language', 'snippet.tags'])
            ->latest()->get();

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'Purchase history' => $orders,
                'Download links' => $download_links,
                'Favorites' => $favorites,
            ]
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|regex:/^09\d{9}$/|unique:users,phone_number,' . auth()->id(),
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number
        ]);

        Log::create([
            'user_id' => $user->id,
            'event' => 'ویرایش پروفایل',
            'payload' => json_encode([
                'id' => $user->id,
                'new_name' => $user->name,
                'new_phone_number' => $user->phone_number
            ]),
            'status' => 'success',
        ]);

        return response()->json([
            'data' => [
                'message' => 'پروفایل شما با موفقیت ویرایش شد.',
                'user' => new UserResource($user),
            ]
        ]);
    }
}
