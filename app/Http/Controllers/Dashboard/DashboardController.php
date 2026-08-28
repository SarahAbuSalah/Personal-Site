<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Setting;
use App\Models\Project;
use App\Models\Message;
use App\Models\Skill;
use App\Models\ContactMessage;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage; 

class DashboardController extends Controller
{
    function index()
    {
        $activeProjectsCount = Project::count();
        $newMessagesCount = Message::count();
        $skillsCount = Skill::count();

        $recentProjects = Project::latest()->take(3)->get();

        return view('dashboard', compact(
            'activeProjectsCount',
            'newMessagesCount',
            'skillsCount',
            'recentProjects'
        ));
    }

    function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('dashboard.settings', compact('settings'));
    }

    public function settings_save(Request $request)
    {
        if ($request->hasFile('profile_image')) {
            $oldImage = Setting::where('key', 'profile_image')->value('value');

            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            $imagePath = $request->file('profile_image')->store('profile', 'public');

            Setting::updateOrCreate(
                ['key' => 'profile_image'],
                ['value' => $imagePath]
            );
        }

        $settings = $request->except(['_token', '_method', 'profile_image']);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return redirect()->back()->with('success', 'Settings updated successfully!');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $imagePath = $request->file('profile_image')->store('profile', 'public');

            $user->profile_image = $imagePath;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile image updated successfully!');
    }

}
