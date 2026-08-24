<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Mail\ContactUs;
use App\Models\Message;
use App\Models\Project;
use App\Models\Language;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Http\Request;
use function Flasher\Prime\flash;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{
    public function index()
    {
        return view('front.index');
    }

    public function resume()
    {
        $experiences = Experience::all();
        $educations = Education::all();
        $skills = Skill::all();
        $languages = Language::all();

        return view('front.resume', compact('experiences', 'educations', 'skills', 'languages'));
    }

    public function projects(Request $request)
{
    $query = Project::query();

    // البحث
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('description', 'like', '%' . $request->search . '%');
        });
    }

    // الترتيب (الفلتر)
    $sort = $request->get('sort', 'latest'); // الافتراضي الأحدث
    if ($sort == 'oldest') {
        $query->oldest();
    } elseif ($sort == 'name_asc') {
        $query->orderBy('title', 'asc');
    } elseif ($sort == 'name_desc') {
        $query->orderBy('title', 'desc');
    } else {
        $query->latest();
    }

    $projects = $query->paginate(4)->appends($request->all());

    return view('front.projects', compact('projects'));
}

    public function showProject($id)
    {
        $project = Project::findOrFail($id);
        return view('front.project-show', compact('project'));
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function contact_mail(Request $request)
    {
        $request->validate([
            'name'    => 'required|min:2|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|max:16',
            'message' => 'nullable|string',
        ]);

        Message::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'message' => $request->message,
        ]);

        Mail::to('admin@gmail.com')->send(new ContactUs($request->except('_token')));

        flash()->success('Your Message Was Sent Successfully');
        return redirect()->back();
    }
}
