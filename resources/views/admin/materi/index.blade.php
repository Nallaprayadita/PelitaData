@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Data Materi</h3>

        {{-- TOMBOL TAMBAH --}}
        <a href="{{ route('admin.materi.create') }}"
           class="btn"
           style="background-color:#163d5c; color:white; border:none;">
            Tambah Materi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-bordered table-hover mb-0">

                {{-- HEADER BIRU DASHBOARD --}}
                <thead style="background-color:#163d5c; color:white;">
                    <tr class="text-center">
                        <th width="60">No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th width="120">Gambar</th>
                        <th width="120">Video</th>
                        <th width="260">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($materi as $m)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>{{ $m->judul }}</td>

                        <td class="text-center">
                            <span class="badge bg-secondary">
                                {{ $m->kategori }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($m->gambar)
                                <img src="{{ asset('uploads/materi/'.$m->gambar) }}"
                                     class="img-fluid rounded"
                                     style="max-height:60px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($m->link_video)
                                <a href="{{ $m->link_video }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-success">
                                    Lihat
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.materi.quiz.index', $m->id) }}"
                               class="btn btn-info btn-sm mb-1">
                                Quiz
                            </a>

                            <a href="{{ route('admin.materi.edit', $m->id) }}"
                               class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="{{ route('admin.materi.destroy', $m->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus materi ini?')"
                                        class="btn btn-danger btn-sm mb-1">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada materi
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
