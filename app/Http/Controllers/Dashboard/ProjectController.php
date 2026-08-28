<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\project;
use App\Models\Education;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage; 

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Project::query();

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

        $projects = $query->paginate(10)->appends($request->all());

        return view('dashboard.projects.index', compact('projects'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required',
        ]);

        $path = $request->file('image')->store('uploads', 'custom');

        Project::create([
            'title' =>  $request->title,
            'image' =>  $path,
            'description' =>  $request->description,
            'link' =>  $request->link,
        ]);
        flash()->success('Project Created Successfully!');
        return  redirect()->route('projects.index');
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
    public function edit(Project $project)
    {
        return view('dashboard.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $path = $project->image;

        if ($request->hasFile('image')) {
            if ($project->image && Storage::disk('custom')->exists($project->image)) {
                Storage::disk('custom')->delete($project->image);
            }
            $path = $request->file('image')->store('uploads', 'custom');
        }

        $project->update([
            'title' =>  $request->title,
            'image' =>  $path,
            'description' =>  $request->description,
            'link' =>  $request->link,
        ]);
        flash()->success('Project Updated Successfully!');
        return  redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if ($project->image && Storage::disk('custom')->exists($project->image)) {
            Storage::disk('custom')->delete($project->image);
        }

        $project->delete();
        flash()->warning('Project Deleted Successfully!');
        return  redirect()->route('projects.index');
    }
}
