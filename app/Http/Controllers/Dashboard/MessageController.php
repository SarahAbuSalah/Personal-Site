<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\message;
use App\Models\project;
use App\Models\Education;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function messages()
    {
        $messages = message::latest()->paginate(10);
        return view('dashboard.messages.index' , compact('messages'));
    }
    public function messages_show(Message $message)
    {
        return view('dashboard.messages.show' , compact('message'));
    }
}
