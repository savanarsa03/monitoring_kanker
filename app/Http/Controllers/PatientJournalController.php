<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientJournal;

class PatientJournalController extends Controller
{
    public function index()
    {
        $journals = auth()->user()->journals()->latest()->get();
        return view('pasien.journal.index', compact('journals'));
    }

    public function create()
    {
        return view('pasien.journal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'gejala' => 'nullable|string',
            'tingkat_nyeri' => 'nullable|string',
            'catatan' => 'nullable|string'
        ]);

        PatientJournal::create([
            'user_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'gejala'  => $request->gejala,
            'tingkat_nyeri' => $request->tingkat_nyeri,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('patient.journal.index')->with('success','Jurnal berhasil disimpan');
    }
}
