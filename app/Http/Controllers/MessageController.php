<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Notification;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $inbox = Message::where('receiver_id', $user->user_id)->with('sender')->latest()->paginate(20);
        return view('messages.index', compact('inbox'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'receiver_id' => 'required|exists:users,user_id',
            'content' => 'required|string',
            'booking_id' => 'nullable|exists:bookings,booking_id',
        ]);

        $data['sender_id'] = auth()->id();
        $data['sent_at'] = now();

        $message = Message::create($data);

        Notification::create([
            'user_id' => $data['receiver_id'],
            'type' => 'message',
            'content' => 'New message from ' . auth()->user()->name
        ]);

        return back()->with('success','Message sent.');
    }
}