<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Skill::query();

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

        $skills = $query->paginate(10)->appends($request->all());

        return view('dashboard.skills.index', compact('skills'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.skills.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        Skill::create([
            'title' =>  $request->title,
        ]);
        flash()->success('Skill Created Successfully!');
        return  redirect()->route('skills.index');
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
    public function edit(Skill $skill)
    {
        return view('dashboard.skills.edit', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'title' => 'required',
        ]);
        $skill->update([
            'title' =>  $request->title,
        ]);
        flash()->success('Education Updated Successfully!');
        return  redirect()->route('skills.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        $skill->delete();
        flash()->warning('Skill Deleted Successfully!');
        return  redirect()->route('skills.index');
    }
}
