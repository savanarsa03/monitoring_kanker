<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reminder;

class ReminderController extends Controller
{
     public function index()
    {
        $reminders = Reminder::where('user_id', auth()->id())->get();
        return view('pasien.reminder.index', compact('reminders'));
    }

    public function create()
    {
        return view('pasien.reminder.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'judul' => 'required',
        'deskripsi' => 'nullable',
        'tanggal' => 'required|date',
        'waktu' => 'required',
        ]);

        Reminder::create([
        'user_id' => auth()->id(),
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'tanggal' => $request->tanggal,
        'waktu' => $request->waktu,
        'status' => 'belum',
        ]);

        return redirect()->route('pasien.dashboard')->with('success', 'Reminder berhasil ditambahkan');
    }
}
