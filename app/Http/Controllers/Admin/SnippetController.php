<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Language;
use App\Models\Log;
use App\Models\Snippet;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use function Symfony\Component\String\s;

class SnippetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Snippet::with(['user', 'category', 'language']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $snippets = $query->latest()->paginate(3)->withQueryString();

        return view('admin.snippet.index', compact('snippets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();

        $users = User::all();
        $categories = Category::all();
        $languages = Language::all();
        $tags = Tag::all();

        return view('admin.snippet.create', compact(['users', 'categories', 'languages', 'tags']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'language_id' => 'required|integer|exists:languages,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_name' => 'required|file|mimes:zip,rar,txt,php,js|max:102400',
            'price' => 'required|numeric|min:0',
            'difficulty' => 'required|in:easy,medium,hard',
            'status' => 'required|in:draft,published',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        $snippet = Snippet::create([
            'user_id' => auth()->user()->id,
            'category_id' => $request->category_id,
            'language_id' => $request->language_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'difficulty' => $request->difficulty,
            'status' => $request->status,
        ]);


        $category_slug = Category::where('id', $request->category_id)->first()->slug;


        if ($request->hasFile('image')) {
            $image = $request->image;
            $image_name = 'snippet_' . $snippet->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image_path = '/uploads/images/snippets/' . $category_slug;
            $image->storeAs($image_path, $image_name);

            $snippet->image = $image_name;
            $snippet->image_path = $image_path;
        }
        $file = $request->file('file_name');
        $file_path = '/uploads/files/snippets/' . $category_slug;
        $file_name = 'snippet_' . $snippet->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($file_path, $file_name);
        $snippet->file_name = $file_name;
        $snippet->file_path = $file_path;

        $snippet->save();


        if ($request->has('tag_ids')) {
            $snippet->tags()->sync($request->tag_ids);
        }

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'افزودن محصول جدید.',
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

        return redirect()->route('admin.snippets.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Snippet $snippet)
    {
        $this->authorizeAdmin();

        return view('admin.snippet.show', compact('snippet'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Snippet $snippet)
    {
        $this->authorizeAdmin();

        $users = User::all();
        $categories = Category::all();
        $languages = Language::all();
        $tags = Tag::all();

        return view('admin.snippet.edit', compact('snippet', 'users', 'categories', 'languages', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Snippet $snippet)
    {
        $this->authorizeAdmin();

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'language_id' => 'required|integer|exists:languages,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_name' => 'nullable|file|mimes:zip,rar,txt,php,js|max:102400',
            'price' => 'required|numeric|min:0',
            'difficulty' => 'required|in:easy,medium,hard',
            'status' => 'required|in:draft,published',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        $category_slug = Category::where('id', $request->category_id)->first()->slug;


        if ($request->hasFile('image')) {
            if ($snippet->image && $snippet->image_path) {
                $old_image_path = public_path($snippet->image_path . '/' . $snippet->image);
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }
            $image = $request->image;
            $image_name = 'snippet_' . $snippet->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image_path = '/uploads/images/snippets/' . $category_slug;
            $image->storeAs($image_path, $image_name);

            $snippet->image_path = $image_path;
            $snippet->image = $image_name;
        }
        if ($request->hasFile('file_name')) {
            if ($snippet->file_name) {
                $old_file_path = public_path('/uploads/files/snippets/' . $category_slug . '/' . $snippet->file_name);
                if (file_exists($old_file_path)) {
                    unlink($old_file_path);
                }
            }
            $file = $request->file('file_name');
            $file_path = '/uploads/files/snippets/' . $category_slug;
            $file_name = 'snippet_' . $snippet->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs($file_path, $file_name);

            $snippet->file_name = $file_name;
            $snippet->file_path = $file_path;
        }

        $snippet->update([
            'category_id' => $request->category_id,
            'language_id' => $request->language_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'difficulty' => $request->difficulty,
            'status' => $request->status,
        ]);

        if ($request->has('tag_ids')) {
            $snippet->tags()->sync($request->tag_ids);
        }

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'ویرایش محصول.',
            'payload' => json_encode([
                'id' => $snippet->id,
                'new_title' => $snippet->title,
                'new_category' => $snippet->category->name,
                'new_language' => $snippet->language->name,
                'new_price' => $snippet->price,
                'new_difficulty' => $snippet->difficulty,
                'new_status' => $snippet->status,
            ]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.snippets.show', compact('snippet'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Snippet $snippet)
    {
        $this->authorizeAdmin();

        if ($snippet->image && $snippet->image_path) {
            $old_image_path = public_path($snippet->image_path . '/' . $snippet->image);
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }
        }

        if ($snippet->file_name) {
            $old_file_path = public_path($snippet->file_path . '/' . $snippet->file_name);
            if (file_exists($old_file_path)) {
                unlink($old_file_path);
            }
        }

        $snippet->delete();

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'حذف محصول.',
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

        return redirect()->route('admin.snippets.index');
    }


    public function download(Request $request, Snippet $snippet)
    {
        $this->authorizeAdmin();

        $file_path = public_path($snippet->file_path);

        $file_path = $file_path . '/' . $snippet->file_name;

        if (!file_exists($file_path)) {
            Log::create([
                'user_id' => auth()->user()->id,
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
                'status' => 'failed',
            ]);

            abort(404, 'فایل یافت نشد.');
        }

        Log::create([
            'user_id' => auth()->user()->id,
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

    protected function authorizeAdmin()
    {
        $user = auth()->user();
        if (!$user || $user->role->name == 'user') {
            abort(403, 'شما اجازه دسترسی به این صفحه را ندارید');
        }
    }

}
