<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;

class LiterasiDataController extends Controller
{
    /* =========================
       USER / PUBLIK (DENGAN SEARCH + PAGINATION)
    ========================= */
    public function userIndex()
    {
        $query = Materi::query();

        if (request('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%');
            });
        }

        // 🔥 INI YANG DIPERBAIKI
        $materi = $query->latest()
                        ->paginate(9)
                        ->withQueryString();

        return view('literasi-data', compact('materi'));
    }

    /* =========================
       DETAIL MATERI
    ========================= */
    public function show($id)
    {
        $materi = Materi::findOrFail($id);
        return view('materi-detail', compact('materi'));
    }

    /* =========================
       ADMIN
    ========================= */
    public function index()
    {
        $materi = Materi::latest()->get();
        return view('admin.materi.index', compact('materi'));
    }

    public function create()
    {
        return view('admin.materi.create');
    }

    /* =========================
       STORE
    ========================= */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'      => 'required|string|max:255',
            'kategori'   => 'required|string|max:100',
            'deskripsi'  => 'required|string',
            'link_video' => 'nullable|string|max:255',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'file'       => 'nullable|mimes:pdf|max:5120',
        ]);

        $uploadPath = public_path('uploads/materi');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaGambar = time().'_'.$gambar->getClientOriginalName();
            $gambar->move($uploadPath, $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        if ($request->hasFile('file')) {
            $pdf = $request->file('file');
            $namaFile = time().'_'.$pdf->getClientOriginalName();
            $pdf->move($uploadPath, $namaFile);
            $data['file'] = $namaFile;
        }

        Materi::create($data);

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Materi berhasil ditambahkan');
    }

    /* =========================
       EDIT
    ========================= */
    public function edit(Materi $materi)
    {
        return view('admin.materi.edit', compact('materi'));
    }

    /* =========================
       UPDATE
    ========================= */
    public function update(Request $request, Materi $materi)
    {
        $data = $request->validate([
            'judul'      => 'required|string|max:255',
            'kategori'   => 'required|string|max:100',
            'deskripsi'  => 'required|string',
            'link_video' => 'nullable|string|max:255',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'file'       => 'nullable|mimes:pdf|max:20480',
        ]);

        $uploadPath = public_path('uploads/materi');

        if ($request->hasFile('gambar')) {

            if ($materi->gambar && file_exists($uploadPath.'/'.$materi->gambar)) {
                unlink($uploadPath.'/'.$materi->gambar);
            }

            $gambar = $request->file('gambar');
            $namaGambar = time().'_'.$gambar->getClientOriginalName();
            $gambar->move($uploadPath, $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        if ($request->hasFile('file')) {

            if ($materi->file && file_exists($uploadPath.'/'.$materi->file)) {
                unlink($uploadPath.'/'.$materi->file);
            }

            $pdf = $request->file('file');
            $namaFile = time().'_'.$pdf->getClientOriginalName();
            $pdf->move($uploadPath, $namaFile);
            $data['file'] = $namaFile;
        }

        $materi->update($data);

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Materi berhasil diupdate');
    }

    /* =========================
       DELETE
    ========================= */
    public function destroy(Materi $materi)
    {
        $uploadPath = public_path('uploads/materi');

        if ($materi->gambar && file_exists($uploadPath.'/'.$materi->gambar)) {
            unlink($uploadPath.'/'.$materi->gambar);
        }

        if ($materi->file && file_exists($uploadPath.'/'.$materi->file)) {
            unlink($uploadPath.'/'.$materi->file);
        }

        $materi->delete();

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus');
    }
}