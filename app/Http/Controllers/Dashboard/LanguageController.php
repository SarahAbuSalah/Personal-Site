<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Language::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'latest');
        if ($sort == 'oldest') {
            $query->oldest();
        } elseif ($sort == 'name_asc') {
            $query->orderBy('title', 'asc');
        } elseif ($sort == 'name_desc') {
            $query->orderBy('title', 'desc');
        } else {
            $query->latest();
        }

        $languages = $query->paginate(10)->appends($request->all());

        return view('dashboard.languages.index', compact('languages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.languages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        Language::create([
            'title' =>  $request->title,
        ]);
        flash()->success('Language Created Successfully!');
        return  redirect()->route('languages.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Language $language)
    {
        return view('dashboard.languages.edit', compact('language'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Language $language)
    {
        $request->validate([
            'title' => 'required',
        ]);
        $language->update([
            'title' =>  $request->title,
        ]);
        flash()->success('Education Updated Successfully!');
        return  redirect()->route('languages.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Language $language)
    {
        $language->delete();
        flash()->warning('Language Deleted Successfully!');
        return  redirect()->route('languages.index');
    }
}
