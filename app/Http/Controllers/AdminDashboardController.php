<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Quiz;
use App\Models\HasilQuiz;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // =========================
        // TOTAL DATA
        // =========================
        $jumlahMateri   = Materi::count();
        $jumlahQuiz     = Quiz::count();

        // =========================
        // DATA KELULUSAN
        // =========================
        $lulus = HasilQuiz::where('status', 'lulus')->count();

        //  SESUAI DATABASE (pakai spasi)
        $tidakLulus = HasilQuiz::where('status', 'tidak lulus')->count();

        // =========================
        // QUIZ PER BULAN (UNTUK LINE CHART)
        // =========================
        $dataBulanan = HasilQuiz::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $quizPerBulan = [];

        for ($i = 1; $i <= 12; $i++) {
            $quizPerBulan[] = $dataBulanan[$i] ?? 0;
        }

        // =========================
        // TAMBAHAN (UNTUK DASHBOARD)
        // =========================
        $progressPeserta = HasilQuiz::with(['user', 'materi'])->get();

        // =========================
        // KIRIM KE VIEW
        // =========================
        return view('admin.dashboard', compact(
            'jumlahMateri',
            'jumlahQuiz',
            'lulus',
            'tidakLulus',
            'quizPerBulan',
            'progressPeserta'
        ));
    }

    // 🔥 TAMBAHAN UNTUK HALAMAN PROGRESS
    public function progressPeserta()
    {
        $data = HasilQuiz::with(['user', 'materi'])->get();

        return view('admin.progress', compact('data'));
    }
}