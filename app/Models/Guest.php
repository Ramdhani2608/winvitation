<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $table = 'guests';
    protected $fillable = [
        'nama_tamu',
        'no_hp',
        'alamat',
        'keterangan',
        'foto',
    ];
}
