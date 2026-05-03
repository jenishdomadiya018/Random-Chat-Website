<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatQueue extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
