<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    protected $fillable = [
    'user_id',
    'nama',
    'alamat',
    'no_hp',
    'tempat_lahir',
    'tanggal_lahir',
    'pendidikan',
    'pekerjaan',
    'jenis_kelamin',
    'stadium_kanker',
    'siklus_kemoterapi',
    'keluarga_nama',
    'keluarga_alamat',
    'keluarga_no_hp',
        'hubungan_keluarga',
    ];

public function user()
{
    return $this->belongsTo(User::class);
}
}
