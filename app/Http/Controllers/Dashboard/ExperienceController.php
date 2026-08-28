<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

use function Flasher\Prime\flash;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Experience::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('company', 'like', '%' . $request->search . '%')
                    ->orWhere('location', 'like', '%' . $request->search . '%');
            });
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

        $experiences = $query->paginate(10)->appends($request->all());

        return view('dashboard.experiences.index', compact('experiences'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.experiences.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'company' => 'required',
            'location' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        Experience::create([
            'title' =>  $request->title,
            'company' =>  $request->company,
            'location' =>  $request->location,
            'start_date' =>  $request->start_date,
            'end_date' =>  $request->end_date,
            'description' =>  $request->description,
        ]);
        flash()->success('Experience Created Successfully!');
        return  redirect()->route('experiences.index');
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
    public function edit(Experience $experience)
    {
        return view('dashboard.experiences.edit', compact('experience'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Experience $experience)
    {
        $request->validate([
            'title' => 'required',
            'company' => 'required',
            'location' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $experience->update([
            'title' =>  $request->title,
            'company' =>  $request->company,
            'location' =>  $request->location,
            'start_date' =>  $request->start_date,
            'end_date' =>  $request->end_date,
            'description' =>  $request->description,
        ]);
        flash()->success('Experience Updated Successfully!');
        return  redirect()->route('experiences.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience)
    {
        $experience->delete();
        flash()->warning('Experience Deleted Successfully!');
        return  redirect()->route('experiences.index');
    }
}
