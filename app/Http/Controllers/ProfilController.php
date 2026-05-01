<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\HasilQuiz;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // =========================
        // TOTAL MATERI
        // =========================
        $totalMateri = Materi::count();

        // =========================
        // AMBIL DATA HASIL QUIZ
        // =========================
        $hasil = HasilQuiz::with('materi')
                    ->where('user_id', $userId)
                    ->get();

        $quizDikerjakan = $hasil->count();

        // =========================
        // STATUS KELULUSAN
        // =========================
        $lulus = $hasil->where('nilai', '>=', 70)->count();
        $tidakLulus = $hasil->where('nilai', '<', 70)->count();

        // =========================
        // PROGRESS MATERI
        // =========================
        $materiProgress = Materi::all()->map(function ($materi) use ($hasil) {

            $dataMateri = $hasil->where('materi_id', $materi->id);

            $nilai = $dataMateri->max('nilai');

            return [
                'judul' => $materi->judul,
                'progress' => $nilai ?? 0
            ];
        });

        // =========================
        // DATA GRAFIK
        // =========================
        $labels = [];
        $nilai = [];

        foreach ($hasil as $item) {
            $labels[] = $item->materi->judul ?? 'Materi';
            $nilai[]  = $item->nilai;
        }

        // =========================
        // DATA SERTIFIKAT
        // =========================
        $materis = Materi::all();

        $materiSelesai = $hasil
            ->where('nilai', '>=', 70)
            ->pluck('materi_id')
            ->toArray();

        $sertifikat = $hasil->where('nilai', '>=', 70);

        return view('profil', compact(
            'totalMateri',
            'quizDikerjakan',
            'lulus',
            'tidakLulus',
            'sertifikat',
            'labels',
            'nilai',
            'materiProgress',
            'materis',
            'materiSelesai'
        ));
    }

    // ===============================
    // UPDATE FOTO PROFIL
    // ===============================
    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = auth()->user();

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');
            $namaFile = time() . '.' . $file->getClientOriginalExtension();

            $tujuan = public_path('storage/foto');

            if (!file_exists($tujuan)) {
                mkdir($tujuan, 0777, true);
            }

            $file->move($tujuan, $namaFile);

            $user->foto = $namaFile;
            $user->save();
        }

        return redirect()->route('profil')
            ->with('success', 'Foto profil berhasil diperbarui');
    }
}