<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    // Display all contact messages, newest first.
    public function index()
    {
        $messages = Message::latest()->get();

        return view('admin.messages.index', compact('messages'));
    }

    // Display an individual message.
    public function show(Message $message)
    {
        return view('admin.messages.show', compact('message'));
    }
}
