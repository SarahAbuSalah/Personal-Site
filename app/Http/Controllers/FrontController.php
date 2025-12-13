<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Mail\ContactUs;
use App\Models\message;
use App\Models\project;
use App\Models\Language;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Http\Request;

use function Flasher\Prime\flash;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{

    public function index() {
        return view('front.index');
    }

    public function resume() {

        $experiences = Experience::all() ;
        $educations = Education::all() ;
        $skills = Skill::all() ;
        $languages = Language::all() ;

        return view('front.resume' , compact('experiences' , 'educations' , 'skills' , 'languages'));
    }

    public function projects() {
        $projects = project::all() ;
        return view('front.projects' , compact('projects'));
    }

    public function contact() {
        //$massages = message::all();
        return view('front.contact');
    }

    public function contact_mail(Request $request) {
        // dd($request->all());
       $request->validate([
        'name' => 'required|min:2|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|max:16',
       ]);
       // Save Message To DataBase
       message::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'message' => $request->message,
       ]);

       Mail::to('admin@gmail.com')->send(new ContactUs($request->except('_token')));
       flash()->success('Your Message Was Send Successfully');
       return redirect()->back();
    }

}
