@extends('layouts.admin')

@section('content')

<div class="mt-4 px-4">

    <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 900px;">
        <div class="card-header text-white fw-bold rounded-top-4" style="background:#0b2e4e;">
            Tambah Materi
        </div>

        <div class="card-body p-4">

            {{-- TAMPILKAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.materi.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Materi</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           required>
                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text"
                           name="kategori"
                           class="form-control"
                           value="{{ old('kategori') }}"
                           required>
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Materi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              required>{{ old('deskripsi') }}</textarea>
                </div>

                {{-- LINK VIDEO --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Link Video (Opsional)</label>
                    <input type="text"
                           name="link_video"
                           class="form-control"
                           value="{{ old('link_video') }}"
                           placeholder="https://youtube.com/watch?v=xxxx">
                    <small class="text-muted">
                        Masukkan link YouTube jika ada (boleh dikosongkan).
                    </small>
                </div>

                {{-- GAMBAR --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Materi</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/png,image/jpeg">
                    <small class="text-muted">JPG / PNG • Max 2MB</small>
                </div>

                {{-- FILE PDF --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">File Materi (PDF)</label>
                    <input type="file"
                           name="file"
                           class="form-control"
                           accept="application/pdf">
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        Simpan Materi
                    </button>

                    <a href="{{ route('admin.materi.index') }}"
                       class="btn btn-secondary px-4">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
