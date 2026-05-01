@extends('layouts.admin')

@section('content')

<style>
    .form-wrapper {
        background: #f5f7fb;
        padding: 24px;
        border-radius: 16px;
        min-height: calc(100vh - 100px);
    }

    .form-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(0,0,0,.05);
        max-width: 900px;
        margin: auto;
    }

    .form-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
        color: #374151;
    }

    .form-control-custom {
        width: 100%;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 12px 14px;
        font-size: 14px;
        transition: .2s;
    }

    /* Fokus biru dashboard */
    .form-control-custom:focus {
        outline: none;
        border-color: #163d5c;
        box-shadow: 0 0 0 3px rgba(22,61,92,.15);
    }

    textarea.form-control-custom {
        min-height: 140px;
        resize: vertical;
    }

    .current-image img {
        max-width: 260px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
    }

    .pdf-btn {
        border-radius: 10px;
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-custom {
        padding: 10px 18px;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* BIRU DASHBOARD */
    .btn-primary-custom {
        background: #163d5c;
        color: #ffffff;
    }

    .btn-primary-custom:hover {
        background: #0f2c44;
    }

    .btn-secondary-custom {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-secondary-custom:hover {
        background: #d1d5db;
    }
</style>

<div class="form-wrapper">

    <div class="form-card">

        <div class="form-title">
            Edit Materi
        </div>

        <form action="{{ route('admin.materi.update', $materi->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- JUDUL --}}
            <div class="mb-3">
                <label class="form-label">Judul Materi</label>
                <input type="text"
                       name="judul"
                       class="form-control-custom"
                       value="{{ old('judul', $materi->judul) }}"
                       required>
            </div>

            {{-- KATEGORI --}}
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text"
                       name="kategori"
                       class="form-control-custom"
                       value="{{ old('kategori', $materi->kategori) }}"
                       required>
            </div>

            {{-- DESKRIPSI --}}
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control-custom"
                          required>{{ old('deskripsi', $materi->deskripsi) }}</textarea>
            </div>

            {{-- LINK VIDEO --}}
            <div class="mb-3">
                <label class="form-label">Link Video (Opsional)</label>
                <input type="text"
                       name="link_video"
                       class="form-control-custom"
                       value="{{ old('link_video', $materi->link_video) }}"
                       placeholder="https://youtube.com/watch?v=xxxx">
            </div>

            <hr>

            {{-- GAMBAR --}}
            @if($materi->gambar)
                <div class="mb-3 current-image">
                    <label class="form-label">Gambar Saat Ini</label><br>
                    <img src="{{ asset('uploads/materi/'.$materi->gambar) }}">
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Ganti Gambar (Opsional)</label>
                <input type="file"
                       name="gambar"
                       class="form-control-custom"
                       accept="image/png,image/jpeg">
            </div>

            <hr>

            {{-- FILE PDF --}}
            @if($materi->file)
                <div class="mb-3">
                    <label class="form-label">File PDF Saat Ini</label><br>
                    <a href="{{ asset('uploads/materi/'.$materi->file) }}"
                       target="_blank"
                       class="btn btn-outline-primary btn-sm pdf-btn">
                        Lihat PDF
                    </a>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Ganti File PDF (Opsional)</label>
                <input type="file"
                       name="file"
                       class="form-control-custom"
                       accept="application/pdf">
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.materi.index') }}"
                   class="btn-secondary-custom btn-custom">
                    Kembali
                </a>

                <button type="submit"
                        class="btn-primary-custom btn-custom">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
