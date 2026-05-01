@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Judul + Tombol --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Data Hasil Quiz Peserta</h3>

        <a href="{{ route('hasil.export') }}" class="btn btn-success">
            Download Excel
        </a>
    </div>

    {{-- ================= SUMMARY ================= --}}
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm">
                <h6>Total Data</h6>
                <h3>{{ $hasil->count() }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm">
                <h6>Lulus</h6>
                <h3 class="text-success">
                    {{ $hasil->where('status','lulus')->count() }}
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm">
                <h6>Tidak Lulus</h6>
                <h3 class="text-danger">
                    {{ $hasil->where('status','tidak_lulus')->count() }}
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm">
                <h6>Rata-rata Nilai</h6>
                <h3>{{ round($hasil->avg('nilai'),1) }}</h3>
            </div>
        </div>

    </div>

    {{-- ================= TABLE ================= --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle table-bordered">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Materi</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $lastName = null;
                        @endphp

                        @forelse($hasil->sortBy('user.name') as $item)

                        @php
                            $nilai = $item->nilai;

                            if($nilai >= 75){
                                $warna = 'success';
                                $label = 'Lulus';
                            } else {
                                $warna = 'danger';
                                $label = 'Tidak Lulus';
                            }

                            $currentName = $item->user->name ?? '-';
                            $isNewUser = $lastName != $currentName;
                        @endphp

                        <tr class="{{ $isNewUser ? 'table-light' : '' }}">
                            <td class="text-center">{{ $loop->iteration }}</td>

                            {{-- NAMA --}}
                            <td>
                                @if($isNewUser)
                                    <strong>{{ $currentName }}</strong>
                                    @php $lastName = $currentName; @endphp
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>{{ $item->materi->judul ?? '-' }}</td>

                            <td class="text-center">
                                <strong>{{ $nilai }}</strong>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-{{ $warna }}">
                                    {{ $label }}
                                </span>
                            </td>

                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $warna }}"
                                         style="width: {{ $nilai }}%">
                                         {{ $nilai }}%
                                    </div>
                                </div>
                            </td>

                            <td class="text-center">
                                {{ $item->created_at->format('d M Y') }}
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada data hasil quiz
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection