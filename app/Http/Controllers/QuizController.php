<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{

    // ================= LIHAT DAFTAR SOAL =================
    public function index($materiId)
    {
        $materiData = Materi::findOrFail($materiId);
        $quizzes = Quiz::where('materi_id', $materiId)->get();

        return view('admin.quiz.index', [
            'materiData' => $materiData,
            'quizzes' => $quizzes
        ]);
    }


    // ================= FORM TAMBAH SOAL =================
    public function create($materiId)
    {
        $materiData = Materi::findOrFail($materiId);

        return view('admin.quiz.create', [
            'materiData' => $materiData
        ]);
    }


    // ================= SIMPAN SOAL =================
    public function store(Request $request, $materiId)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string',
            'opsi_b' => 'required|string',
            'opsi_c' => 'required|string',
            'opsi_d' => 'required|string',
            'jawaban_benar' => 'required|in:A,B,C,D',
        ]);

        $materi = Materi::findOrFail($materiId);

        Quiz::create([
            'materi_id' => $materiId,
            'judul' => 'Quiz ' . $materi->judul,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar,
        ]);

        return redirect()
            ->route('admin.materi.quiz.index', $materiId)
            ->with('success', 'Soal berhasil ditambahkan');
    }


    // ================= FORM EDIT =================
    public function edit($id)
    {
        $data = Quiz::findOrFail($id);

        return view('admin.quiz.edit', [
            'data' => $data
        ]);
    }


    // ================= UPDATE SOAL =================
    public function update(Request $request, $id)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string',
            'opsi_b' => 'required|string',
            'opsi_c' => 'required|string',
            'opsi_d' => 'required|string',
            'jawaban_benar' => 'required|in:A,B,C,D',
        ]);

        $quiz = Quiz::findOrFail($id);

        $quiz->update([
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar
        ]);

        return redirect()->back()->with('success','Soal berhasil diupdate');
    }


    // ================= HAPUS SOAL =================
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $materiId = $quiz->materi_id;

        $quiz->delete();

        return redirect()
            ->route('admin.materi.quiz.index', $materiId)
            ->with('success','Soal berhasil dihapus');
    }


    // ================= HALAMAN QUIZ USER =================
    public function show($materiId)
    {
        $materi = Materi::findOrFail($materiId);
        $quizzes = Quiz::where('materi_id', $materiId)->get();

        // cek apakah sudah pernah mengerjakan
        $sudah = QuizResult::where('user_id', Auth::id())
            ->where('materi_id', $materiId)
            ->exists();

        return view('quiz', compact('materi','quizzes','sudah'));
    }


    // ================= SUBMIT QUIZ USER =================
    public function submit(Request $request, $materiId)
    {

        // cek jika sudah pernah mengerjakan
        $sudah = QuizResult::where('user_id', Auth::id())
            ->where('materi_id', $materiId)
            ->exists();

        if ($sudah) {
            return redirect()->back()->with('error','Quiz sudah pernah dikerjakan');
        }

        $quizzes = Quiz::where('materi_id', $materiId)->get();

        $benar = 0;
        $total = $quizzes->count();

        foreach ($quizzes as $quiz) {

            $jawabanUser = $request->jawaban[$quiz->id] ?? null;

            if ($jawabanUser && strtoupper($jawabanUser) == $quiz->jawaban_benar) {
                $benar++;
            }

        }

        $nilai = $total > 0 ? round(($benar / $total) * 100) : 0;

        QuizResult::create([
            'user_id' => Auth::id(),
            'materi_id' => $materiId,
            'nilai' => $nilai
        ]);

        return redirect()
            ->route('materi.quiz.result', $materiId)
            ->with('success','Quiz berhasil disubmit');
    }

}