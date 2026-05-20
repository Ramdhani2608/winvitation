<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guestbook extends Model
{
    protected $table = 'comments';

    protected $fillable = [
        'uuid',
        'name',
        'comment',
        'presence',
        'gif_url',
    ];
}
