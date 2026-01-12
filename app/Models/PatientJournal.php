<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientJournal extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal',
        'gejala',
        'tingkat_nyeri',
        'catatan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
