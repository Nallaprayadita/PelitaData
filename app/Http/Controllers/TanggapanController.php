<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tanggapan;

class TanggapanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pesan' => 'required',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        Tanggapan::create([
            'nama' => $request->nama,
            'pesan' => $request->pesan,
            'rating' => $request->rating,
        ]);

        return back()->with('success', 'Tanggapan berhasil dikirim.');
    }
}
