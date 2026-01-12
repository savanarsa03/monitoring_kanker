<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use Illuminate\Http\Request;

class PatientProfileController extends Controller
{
    public function create()
    {
        return view('pasien.profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        PatientProfile::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'pendidikan' => $request->pendidikan,
            'pekerjaan' => $request->pekerjaan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'stadium_kanker' => $request->stadium_kanker,
            'siklus_kemoterapi' => $request->siklus_kemoterapi,
            'keluarga_nama' => $request->keluarga_nama,
            'keluarga_alamat' => $request->keluarga_alamat,
            'keluarga_no_hp' => $request->keluarga_no_hp,
            'hubungan_keluarga' => $request->hubungan_keluarga,
        ]);

        return redirect('/pasien/dashboard')->with('success', 'Profile berhasil dibuat');
    }

    public function show()
    {
        $patient = auth()->user()->patientProfile;

        return view('pasien.profile.show', compact('patient'));
    }
}


