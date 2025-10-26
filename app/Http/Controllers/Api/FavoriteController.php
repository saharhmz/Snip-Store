<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoriteResource;
use App\Http\Resources\SnippetResource;
use App\Models\Favorite;
use App\Models\Snippet;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FavoriteController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        $favorites = $user->favorites()->with(['snippet.category', 'snippet.language', 'snippet.tags', 'user'])->get();


        return response()->json([
            'data' => [
                'favorites' => FavoriteResource::collection($favorites)
            ]
        ]);
    }

    public function addToFavorites(Request $request, Snippet $snippet)
    {
        $user = auth()->user();
        if ($user->favorites()->where('snippet_id', $snippet->id)->exists()) {
            return response()->json([
                'data' => [
                    'message' => 'شما قبلا این اسنیپ را در لیست علایق خود قرار داده اید.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $favorite = Favorite::create([
            'user_id' => $user->id,
            'snippet_id' => $snippet->id
        ]);

        return response()->json([
            'data' => [
                'message' => 'اسنیپ با موفقیت به لیست مورد علاقه های شما اضافه شد.',
                'favorite' => new FavoriteResource($favorite->load(['snippet.category', 'snippet.language', 'snippet.tags', 'user']))

            ]
        ]);
    }

    public function removeFromFavorites(Request $request, Snippet $snippet)
    {
        $user = auth()->user();

        $favorite = $user->favorites()->where('snippet_id', $snippet->id)->first();
        if (!$favorite) {
            return response()->json([
                'data' => [
                    'message' => 'این اسنیپ در لیست علایق شما وجود ندارد.'
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        $favorite->delete();

        return response()->json([
            'data' => [
                'message' => 'اسنیپ با موفقیت از لیست علایق شما حذف شد.'
            ]
        ]);
    }


}
