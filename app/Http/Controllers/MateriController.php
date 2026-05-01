<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $materi = Materi::latest()->get();
        return view('admin.materi.index', compact('materi'));
    }

    // ================= FORM TAMBAH =================
    public function create()
    {
        return view('admin.materi.create');
    }

    // ================= SIMPAN =================
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'file'  => 'required|mimes:pdf|max:5120',
        ]);

        $materi = new Materi();
        $materi->judul = $request->judul;
        $materi->deskripsi = $request->deskripsi;

        // SIMPAN KE storage/app/public/materi
        if ($request->hasFile('file')) {
            $materi->file = $request->file('file')->store('materi', 'public');
        }

        $materi->save();

        return redirect()
            ->route('materi.index')
            ->with('success', 'Materi berhasil ditambahkan');
    }

    // ================= FORM EDIT =================
    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('admin.materi.edit', compact('materi'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'file'  => 'nullable|mimes:pdf|max:5120',
        ]);

        $materi->judul = $request->judul;
        $materi->deskripsi = $request->deskripsi;

        if ($request->hasFile('file')) {
            if ($materi->file && Storage::disk('public')->exists($materi->file)) {
                Storage::disk('public')->delete($materi->file);
            }

            $materi->file = $request->file('file')->store('materi', 'public');
        }

        $materi->save();

        return redirect()
            ->route('materi.index')
            ->with('success', 'Materi berhasil diperbarui');
    }

    // ================= HAPUS =================
    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->file && Storage::disk('public')->exists($materi->file)) {
            Storage::disk('public')->delete($materi->file);
        }

        $materi->delete();

        return redirect()
            ->route('materi.index')
            ->with('success', 'Materi berhasil dihapus');
    }
}
