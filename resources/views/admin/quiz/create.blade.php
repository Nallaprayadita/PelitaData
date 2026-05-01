@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">

    <div class="card shadow rounded-4">
        <div class="card-body">

            <h4 class="mb-4">Tambah Soal Quiz</h4>

            <h6 class="mb-3">
                Materi: <strong>{{ $materiData->judul }}</strong>
            </h6>

            <form action="{{ route('admin.materi.quiz.store', $materiData->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi A</label>
                    <input type="text" name="opsi_a" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi B</label>
                    <input type="text" name="opsi_b" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi C</label>
                    <input type="text" name="opsi_c" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi D</label>
                    <input type="text" name="opsi_d" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jawaban Benar</label>
                    <select name="jawaban_benar" class="form-select" required>
                        <option value="">-- Pilih Jawaban --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Simpan Soal
                    </button>

                    <a href="{{ route('admin.materi.quiz.index', $materiData->id) }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection