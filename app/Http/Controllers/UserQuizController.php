<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Quiz;
use App\Models\HasilQuiz;
use Illuminate\Http\Request;

class UserQuizController extends Controller
{
    /**
     * ================= TAMPILKAN QUIZ KE USER =================
     */
    public function show($materiId)
    {
        $materi = Materi::findOrFail($materiId);
        $quizzes = Quiz::where('materi_id', $materiId)->get();

        // CEK HASIL QUIZ USER
        $hasil = HasilQuiz::where('user_id', auth()->id())
            ->where('materi_id', $materiId)
            ->first();

        // Jika sudah LULUS → tampilkan hasil
        if ($hasil && $hasil->status === 'lulus') {
            return view('hasil_quiz', [
                'nilai'    => $hasil->nilai,
                'status'   => $hasil->status,
                'materiId' => $materiId
            ]);
        }

        // Jika belum pernah atau tidak lulus → boleh kerjakan quiz
        return view('detail_quiz_user', compact('materi', 'quizzes'));
    }


    /**
     * ================= PROSES JAWABAN QUIZ =================
     */
    public function submit(Request $request, $materiId)
    {

        // CEK JIKA SUDAH LULUS → TIDAK BOLEH SUBMIT LAGI
        $cek = HasilQuiz::where('user_id', auth()->id())
            ->where('materi_id', $materiId)
            ->first();

        if ($cek && $cek->status === 'lulus') {
            return redirect()->route('materi.quiz.user', $materiId);
        }

        $jawabanUser = $request->jawaban ?? [];
        $quizzes = Quiz::where('materi_id', $materiId)->get();

        $benar = 0;

        foreach ($quizzes as $quiz) {

            if (
                isset($jawabanUser[$quiz->id]) &&
                $jawabanUser[$quiz->id] === $quiz->jawaban_benar
            ) {
                $benar++;
            }

        }

        $totalSoal = $quizzes->count();

        $nilai = $totalSoal > 0
            ? round(($benar / $totalSoal) * 100)
            : 0;


        // ================= KKM =================
        $kkm = 70;
        $status = $nilai >= $kkm ? 'lulus' : 'tidak_lulus';


        // ================= SIMPAN KE DATABASE =================
        HasilQuiz::updateOrCreate(
            [
                'user_id'   => auth()->id(),
                'materi_id' => $materiId
            ],
            [
                'nilai'  => $nilai,
                'status' => $status
            ]
        );


        // ================= HALAMAN HASIL =================
        return view('hasil_quiz', [
            'nilai'    => $nilai,
            'status'   => $status,
            'materiId' => $materiId
        ]);
    }
}