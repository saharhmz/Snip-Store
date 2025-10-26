<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeAdmin();
        $languages = Language::paginate(5);

        return view('admin.language.index', compact('languages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.language.create');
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
                'unique:languages,name',
            ],
            'extension' => [
                'required',
                'string',
                'max:255',
                'unique:languages,extension',
            ]
        ]);

        $language = Language::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'extension' => $request->extension,
        ]);

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'افزودن زبان جدید.',
            'payload' => json_encode(['name'=>$language->name,'extension'=>$language->extension]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.languages.index')->with('success', 'زبان با موفقیت اضافه شد.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Language $language)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Language $language)
    {
        $this->authorizeAdmin();

        return view('admin.language.edit', compact('language'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Language $language)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('languages')->ignore($language->id),
            ],
            'extension' => [
                'required',
                'string',
                'max:255',
                Rule::unique('languages')->ignore($language->id),
            ]
        ]);

        $language->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'extension' => $request->extension,
        ]);

        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'ویرایش زبان .',
            'payload' => json_encode(['name'=>$language->name,'extension'=>$language->extension]),
            'status' => 'success',
        ]);

        return redirect()->route('admin.languages.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Language $language)
    {
        $this->authorizeAdmin();
        $language->delete();
        Log::create([
            'user_id' => auth()->user()->id,
            'event' => 'حذف زبان .',
            'payload' => json_encode(['name'=>$language->name,'extension'=>$language->extension]),
            'status' => 'success',
        ]);
        return redirect()->route('admin.languages.index')->with('success', 'زبان با موفقیت حذف شد.');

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
