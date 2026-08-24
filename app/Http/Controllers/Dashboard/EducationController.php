<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Education;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Education::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('collage', 'like', '%' . $request->search . '%')
                    ->orWhere('degree', 'like', '%' . $request->search . '%')
                    ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $sort = $request->get('sort', 'latest');
        if ($sort == 'oldest') {
            $query->oldest();
        } elseif ($sort == 'name_asc') {
            $query->orderBy('collage', 'asc');
        } elseif ($sort == 'name_desc') {
            $query->orderBy('collage', 'desc');
        } else {
            $query->latest();
        }

        $educations = $query->paginate(10)->appends($request->all());

        return view('dashboard.educations.index', compact('educations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.educations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'collage' => 'required',
            'location' => 'required',
            'degree' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);
        Education::create([
            'collage' =>  $request->collage,
            'location' =>  $request->location,
            'degree' =>  $request->degree,
            'start_date' =>  $request->start_date,
            'end_date' =>  $request->end_date,
            'description' =>  $request->description,
        ]);
        flash()->success('Education Created Successfully!');
        return  redirect()->route('education.index');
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
    public function edit(Education $education)
    {
        return view('dashboard.educations.edit', compact('education'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $request->validate([
            'collage' => 'required',
            'location' => 'required',
            'degree' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);
        $education->update([
            'collage' =>  $request->collage,
            'location' =>  $request->location,
            'degree' =>  $request->degree,
            'start_date' =>  $request->start_date,
            'end_date' =>  $request->end_date,
            'description' =>  $request->description,
        ]);
        flash()->success('Education Updated Successfully!');
        return  redirect()->route('education.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();
        flash()->warning('Education Deleted Successfully!');
        return  redirect()->route('education.index');
    }
}
