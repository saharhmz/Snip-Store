<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeAdmin();
        $categories = Category::paginate(5);

        return view('admin.category.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'افزودن دسته بندی جدید.',
            'payload' => json_encode(['name' => $category->name]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی با موفقیت اضافه شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this->authorizeAdmin();

        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ]
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'ویرایش دسته بندی .',
            'payload' => json_encode(['category_id' => $category->id, 'new_name' => $category->name]),
            'status' => 'success',
        ]);


        return redirect()->route('admin.categories.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->authorizeAdmin();
        $category->delete();
        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'حذف دسته بندی .',
            'payload' => json_encode(['category_id' => $category->id, 'name' => $category->name]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی با موفقیت حذف شد.');;
    }

    protected function authorizeAdmin()
    {
        $user = auth()->user();
        if (!$user || $user->role->name == 'user') {
            abort(403, 'شما اجازه دسترسی به این صفحه را ندارید');
        }
    }
}
