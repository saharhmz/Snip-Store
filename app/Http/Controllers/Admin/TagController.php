<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $tags = Tag::paginate(5);

        return view('admin.tag.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.tag.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:tags,name',
            ],
        ]);

        $tag = Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'افزودن تگ جدید.',
            'payload' => json_encode(['name'=>$tag->name]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'تگ با موفقیت اضافه شد.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag)
    {
        $this->authorizeAdmin();

        return view('admin.tag.edit', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags')->ignore($tag->id),
            ],
        ]);

        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'ویرایش تگ.',
            'payload' => json_encode(['name'=>$tag->name]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.tags.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $this->authorizeAdmin();

        $tag->delete();

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'حذف تگ.',
            'payload' => json_encode(['name'=>$tag->name]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'تگ با موفقیت حذف شد.');

    }

    protected function authorizeAdmin()
    {
        $user = auth()->user();
        if ( !$user || $user->role->name == 'user' )
        {
            abort(403,'شما اجازه دسترسی به این صفحه را ندارید');
        }
    }
}
