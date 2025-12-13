<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    function index() {
        return view('dashboard');
    }
    function settings() {
        $settings = Setting::pluck('value' , 'key')->toArray();
            return view('dashboard.settings' , compact('settings')) ;
    }
    function settings_save(Request $request) {
            $settings = $request->except('_token' , '_method');
            foreach($settings as $key => $value){
                Setting::updateOrCreate([
                    'key' => $key ,
                ] , [
                    'value' => $value ,
                ]);
            }
            flash()->success('Settings Updated Successfully');
            return redirect()->back();
    }
}
