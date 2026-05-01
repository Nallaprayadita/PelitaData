<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Facades\Auth;
use App\Models\Materi;
use App\Models\HasilQuiz;

class SertifikatController extends Controller
{
    // ✅ HALAMAN ADMIN (MONITOR SERTIFIKAT)
    public function index()
    {
        $data = HasilQuiz::with(['user','materi'])
                ->where('status', 'lulus')
                ->latest()
                ->get();

        return view('admin.sertifikat.index', compact('data'));
    }

    // ✅ DOWNLOAD (USER)
    public function download($materiId)
    {
        $materi = Materi::findOrFail($materiId);

        $nama = Auth::user()->name ?? 'Peserta Bontang Data Academy';
        $tanggal = date('d F Y');

        $hasil = HasilQuiz::where('materi_id', $materiId)
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->first();

        // 🔥 VALIDASI: hanya yang lulus bisa download
        if (!$hasil || $hasil->status != 'lulus') {
            abort(403, 'Belum lulus, tidak bisa download sertifikat');
        }

        $nilai = $hasil->nilai;

        $deskripsi = "Atas keberhasilannya dalam menyelesaikan Quiz {$materi->judul} pada program Bontang Data Academy.";

        $pdf = PDF::loadView('sertifikat', [
            'nama' => $nama,
            'tanggal' => $tanggal,
            'deskripsi' => $deskripsi,
            'nilai' => $nilai
        ])->setPaper('A4', 'landscape');

        return $pdf->download('Sertifikat_'.$materi->judul.'.pdf');
    }
}