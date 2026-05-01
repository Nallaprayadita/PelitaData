<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HasilQuiz;

// ✅ TAMBAHAN EXPORT
use App\Exports\HasilQuizExport;
use Maatwebsite\Excel\Facades\Excel;

class HasilQuizController extends Controller
{
    // =========================
    // LIST HASIL QUIZ
    // =========================
    public function index()
    {
        $hasil = HasilQuiz::with(['user', 'materi'])
                    ->latest()
                    ->get();

        return view('admin.hasil_quiz.index', compact('hasil'));
    }

    // =========================
    // DETAIL HASIL QUIZ
    // =========================
    public function show($id)
    {
        $data = HasilQuiz::with(['user', 'materi'])
                    ->findOrFail($id);

        return view('admin.hasil_quiz.show', compact('data'));
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $data = HasilQuiz::findOrFail($id);
        $data->delete();

        return redirect()->route('admin.hasil-quiz.index')
            ->with('success', 'Data berhasil dihapus');
    }

    // =========================
    // EXPORT EXCEL (TAMBAHAN)
    // =========================
    public function export()
    {
        return Excel::download(new HasilQuizExport, 'hasil-quiz.xlsx');
    }
}