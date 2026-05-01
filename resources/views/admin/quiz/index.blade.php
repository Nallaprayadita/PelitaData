@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Soal Quiz</h4>

        {{-- TOMBOL TAMBAH SOAL --}}
        <a href="{{ route('admin.materi.quiz.create', $materiData->id) }}"
           class="btn"
           style="background-color:#163d5c; color:white; border:none;">
            Tambah Soal
        </a>
    </div>

    <div class="card shadow rounded-4">
        <div class="card-body">

            <h6 class="mb-3">
                Materi: <strong>{{ $materiData->judul }}</strong>
            </h6>

            <table class="table table-bordered table-hover">

                {{-- HEADER --}}
                <thead style="background-color:#163d5c; color:white;">
                    <tr>
                        <th width="5%">No</th>
                        <th>Pertanyaan</th>
                        <th width="15%">Jawaban Benar</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($quizzes as $quiz)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $quiz->pertanyaan }}</td>

                            <td class="text-center">
                                <span class="badge bg-success">
                                    {{ $quiz->jawaban_benar }}
                                </span>
                            </td>

                            {{-- TOMBOL AKSI --}}
                            <td class="text-center">

                                {{-- EDIT --}}
                                <a href="{{ url('/admin/quiz/'.$quiz->id.'/edit') }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                {{-- HAPUS --}}
                                <form action="{{ url('/admin/quiz/'.$quiz->id.'/delete') }}"
                                      method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus soal ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada soal
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            {{-- KEMBALI KE MATERI --}}
            <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary">
                Kembali ke Materi
            </a>

        </div>
    </div>

</div>
@endsection