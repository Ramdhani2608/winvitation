<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'keterangan' => 'required|string',
        ]);

        $guest = Guest::create([
            'uuid' => Str::uuid(),
            'nama_tamu' => $request->nama_tamu,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json([
            'success' => true,
            'guest_uuid' => $guest->uuid,
            'message' => 'Reservasi berhasil dikirim.',
        ], 201);
    }
}
