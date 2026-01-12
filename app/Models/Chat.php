<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['patient_id', 'staff_id', 'staff_role'];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }
}
