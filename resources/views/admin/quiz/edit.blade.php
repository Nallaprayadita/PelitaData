@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">

    <div class="card shadow rounded-4">
        <div class="card-body">

            <h4 class="mb-4">Edit Soal Quiz</h4>

            <form action="{{ url('/admin/quiz/'.$data->id.'/update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" required>{{ $data->pertanyaan }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi A</label>
                    <input type="text" name="opsi_a" class="form-control" value="{{ $data->opsi_a }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi B</label>
                    <input type="text" name="opsi_b" class="form-control" value="{{ $data->opsi_b }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi C</label>
                    <input type="text" name="opsi_c" class="form-control" value="{{ $data->opsi_c }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opsi D</label>
                    <input type="text" name="opsi_d" class="form-control" value="{{ $data->opsi_d }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jawaban Benar</label>
                    <select name="jawaban_benar" class="form-select" required>

                        <option value="A" {{ $data->jawaban_benar == 'A' ? 'selected' : '' }}>A</option>

                        <option value="B" {{ $data->jawaban_benar == 'B' ? 'selected' : '' }}>B</option>

                        <option value="C" {{ $data->jawaban_benar == 'C' ? 'selected' : '' }}>C</option>

                        <option value="D" {{ $data->jawaban_benar == 'D' ? 'selected' : '' }}>D</option>

                    </select>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Update Soal
                    </button>

                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection