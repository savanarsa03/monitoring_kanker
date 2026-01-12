<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Chat;
use App\Models\ChatMessage;

class ChatController extends Controller
{
    public function show(User $staff)
{
    $user = auth()->user();

    $chat = Chat::firstOrCreate([
        'patient_id' => $user->id,
        'staff_id' => $staff->id,
        'staff_role' => $staff->role,
    ]);

    $messages = $chat->messages()->orderBy('created_at')->get();

    return view('chat.show', compact('chat', 'messages', 'staff'));
}
public function send(Request $request)
{
    $request->validate([
        'chat_id' => 'required',
        'message' => 'required'
    ]);

    ChatMessage::create([
        'chat_id' => $request->chat_id,
        'sender_id' => auth()->id(),
        'sender_role' => auth()->user()->role,
        'message' => $request->message,
    ]);

    return back();
}
public function index()
{
    $staff = User::whereIn('role', ['dokter', 'perawat', 'apoteker'])->get();
    return view('chat.index', compact('staff'));
}

}
