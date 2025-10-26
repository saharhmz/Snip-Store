<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SnippetResource;
use App\Models\Download;
use App\Models\Log;
use App\Models\Snippet;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SnippetController extends Controller
{
    public function index(Request $request)
    {
        $query = Snippet::query()->with(['category', 'language', 'tags', 'user'])->where('status', 'published');

        $filters = collect($request->all())->map(fn($value) => is_string($value) ? strtolower($value) : $value);

        if ($filters->get('search')) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                    ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters->get('language')) {
            $query->whereHas('language', fn($q) => $q->where('slug', 'like', "%{$filters['language']}%"));
        }

        if ($filters->get('tag')) {
            $query->whereHas('tags', fn($q) => $q->where('name', 'like', "%{$filters['tag']}%"));
        }

        if ($filters->get('difficulty')) {
            $query->where('difficulty', $filters['difficulty']);
        }

        if ($filters->get('min_price') && $filters->get('max_price')) {
            $query->whereBetween('price', [$filters['min_price'], $filters['max_price']]);
        } elseif ($filters->get('min_price')) {
            $query->where('price', '>=', $filters['min_price']);
        } elseif ($filters->get('max_price')) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if ($filters->get('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', 'like', "%{$filters['category']}%"));
        }

        $snippets = $query->latest()->paginate(3);


        return response()->json([
            'data' => [
                'snippets' => SnippetResource::collection($snippets),
            ]
        ]);
    }

    public function show(Snippet $snippet)
    {
        $user = auth()->user();

        if ($user) {
            $has_purchased = $user->orders()->where('status', 'completed')
                ->whereHas('items', fn($q) => $q->where('snippet_id', $snippet->id))
                ->exists();
        }

        return response()->json([
            'data' => [
                'snippet' => new SnippetResource($snippet->load(['category', 'language', 'tags', 'user'])),
                'is_free' => $snippet->price == 0,
                'can_download' => $snippet->price == 0 || $has_purchased,
                'download_url' => $snippet->price == 0 || $has_purchased
                    ? route('snippets.download', $snippet->id) : null,
            ]
        ]);
    }

    public function download(Request $request, Snippet $snippet)
    {
        $user = auth()->user();

        if ($user) {
            if ($snippet->price != 0) {
                $can_download = $user->orders()->where('status', 'completed')
                    ->whereHas('items', fn($q) => $q->where('snippet_id', $snippet->id))
                    ->exists();
            } else {
                $can_download = true;
            }
        }

        if (!$can_download) {
            return response()->json([
                'message' => 'شما دسترسی به دانلود این محصول را ندارید.'
            ], Response::HTTP_FORBIDDEN);
        }

        $file_path = public_path($snippet->file_path);

        $file_path = $file_path . '/' . $snippet->file_name;

        if (!file_exists($file_path)) {
            return response()->json([
                'message' => 'فایل یافت نشد.'
            ], 404);
        }

        Download::create([
            'user_id' => $user->id,
            'snippet_id' => $snippet->id,
        ]);

        Log::create([
            'user_id' => $user->id,
            'event' => 'دانلود محصول.',
            'payload' => json_encode([
                'id' => $snippet->id,
                'title' => $snippet->title,
                'category' => $snippet->category->name,
                'language' => $snippet->language->name,
                'price' => $snippet->price,
                'difficulty' => $snippet->difficulty,
                'status' => $snippet->status,
            ]),
            'status' => 'success',
        ]);
        return response()->download($file_path, $snippet->file_name);

    }
}
