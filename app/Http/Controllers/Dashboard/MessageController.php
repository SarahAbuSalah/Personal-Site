<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Message; // استخدام مودل واحد موحد
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function index(Request $request) // تغيير اسم الدالة من messages إلى index
{
    $query = Message::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%');
        });
    }

    if ($request->filled('status')) {
        if ($request->status == 'unread') {
            $query->where('is_read', false);
        } elseif ($request->status == 'read') {
            $query->where('is_read', true);
        }
    }

    $sort = $request->get('sort', 'latest');
    if ($sort == 'oldest') {
        $query->oldest();
    } else {
        $query->latest();
    }

    $messages = $query->paginate(10)->appends($request->all());

    return view('dashboard.messages.index', compact('messages'));
}

    public function show($id)
    {
        $message = Message::find($id);

        if (!$message) {
            return redirect()->route('messages.index')->with('error', 'Message not found.');
        }

        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('dashboard.messages.show', compact('message'));
    }
}
