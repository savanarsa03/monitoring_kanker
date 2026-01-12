<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = ['chat_id', 'sender_id', 'sender_role', 'message'];

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }
}
