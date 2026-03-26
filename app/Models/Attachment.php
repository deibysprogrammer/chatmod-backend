<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['message_id', 'file_url', 'file_name', 'mime_type', 'file_size'];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
