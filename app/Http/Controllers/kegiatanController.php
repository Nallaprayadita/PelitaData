<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    // ================= LIST DATA ADMIN =================
    public function index()
    {
        $kegiatan = Kegiatan::latest()->get();
        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    // ================= FORM TAMBAH =================
    public function create()
    {
        return view('admin.kegiatan.create');
    }

    // ================= SIMPAN DATA =================
    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'deskripsi' => 'required',
            'tanggal'   => 'required|date',
            'lokasi'    => 'required|string|max:255',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'judul','kategori','deskripsi','tanggal','lokasi'
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/kegiatan'), $nama);
            $data['gambar'] = $nama;
        }

        Kegiatan::create($data);

        return redirect('/admin/kegiatan')
            ->with('success','Kegiatan berhasil ditambahkan');
    }

    // ================= FORM EDIT =================
    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    // ================= UPDATE DATA =================
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'deskripsi' => 'required',
            'tanggal'   => 'required|date',
            'lokasi'    => 'required|string|max:255',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'judul','kategori','deskripsi','tanggal','lokasi'
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/kegiatan'), $nama);
            $data['gambar'] = $nama;
        }

        $kegiatan->update($data);

        return redirect('/admin/kegiatan')
            ->with('success','Kegiatan berhasil diupdate');
    }

    // ================= DETAIL KEGIATAN (FRONTEND) =================
    public function show($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('kegiatan_detail', compact('kegiatan'));
    }

    // ================= HAPUS DATA =================
    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->delete();

        return redirect('/admin/kegiatan')
            ->with('success','Kegiatan berhasil dihapus');
    }
}
