@extends('layouts.app')

@section('title', 'Literasi Data')

@section('content')
<section class="py-5">
    <div class="container">

        <h3 class="fw-bold text-center mb-2">
            Materi Literasi Data
        </h3>

        <p class="text-center text-muted mb-5">
            Materi pembelajaran untuk meningkatkan pemahaman literasi data.
        </p>

        {{-- ================= SEARCH ================= --}}
        <form method="GET" action="{{ route('literasi.data') }}" class="mb-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="search-box">
                        <input type="text"
                               name="search"
                               placeholder="Cari materi literasi data..."
                               value="{{ request('search') }}">
                        <button type="submit">
                            Cari
                        </button>
                    </div>
                </div>
            </div>
        </form>

        {{-- ================= CARD LIST ================= --}}
        <div class="row g-4">
            @forelse ($materi as $item)
                <div class="col-lg-4 col-md-6">

                    <a href="{{ route('materi.show', $item->id) }}"
                       class="text-decoration-none text-dark">

                        <div class="card materi-card h-100 border-0 shadow rounded-4 overflow-hidden">

                            {{-- GAMBAR --}}
                            <div style="aspect-ratio:15/9; overflow:hidden;">
                                @if ($item->gambar)
                                    <img src="{{ asset('uploads/materi/'.$item->gambar) }}"
                                         class="w-100 h-100"
                                         style="object-fit:cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                                        Tidak ada gambar
                                    </div>
                                @endif
                            </div>

                            {{-- BODY --}}
                            <div class="card-body pt-3">

                                <span class="badge bg-dashboard mb-2">
                                    {{ $item->kategori ?? 'Micro Skill' }}
                                </span>

                                <h5 class="fw-bold mb-2">
                                    {{ $item->judul }}
                                </h5>

                                <p class="text-muted small mb-0">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}
                                </p>

                            </div>

                        </div>
                    </a>

                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    Belum ada materi tersedia
                </div>
            @endforelse
        </div>

        {{-- 🔥 PAGINATION FIX --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $materi->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

{{-- ================= STYLE ================= --}}
<style>
.search-box {
    display: flex;
    background: #f1f5f9;
    border-radius: 50px;
    padding: 6px;
    border: 2px solid #0f3a5f;
    transition: 0.3s;
}

.search-box input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 10px 15px;
    font-size: 14px;
    outline: none;
}

.search-box button {
    background: #0f3a5f;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 600;
    transition: 0.3s;
}

.search-box button:hover {
    background: #0b2a45;
}

.search-box:focus-within {
    box-shadow: 0 0 0 3px rgba(15,58,95,0.2);
    background: #ffffff;
}

/* ===== CARD EFFECT ===== */
.materi-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.materi-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.materi-card:active {
    transform: scale(0.98);
}

/* 🔥 PAGINATION STYLE */
.pagination {
    gap: 6px;
}

.pagination .page-link {
    border-radius: 12px;
    border: none;
    padding: 8px 14px;
    color: #0f3a5f;
    background: #f1f5f9;
    transition: 0.2s;
}

.pagination .page-link:hover {
    background: #0f3a5f;
    color: #fff;
}

.pagination .active .page-link {
    background: #0f3a5f;
    color: #fff;
}
</style>

@endsection