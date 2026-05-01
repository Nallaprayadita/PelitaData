@extends('layouts.app')

@section('title', 'Detail Materi')

@section('content')
<section class="py-5 bg-light">
    <div class="container-fluid px-5">

        <div class="row justify-content-center">
            <div class="col-xl-11 col-lg-12">

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">

                    <div class="row align-items-center g-5">

                        {{-- FOTO --}}
                        <div class="col-md-6">
                            <div class="image-box">
                                @if ($materi->gambar)
                                    <img src="{{ asset('uploads/materi/'.$materi->gambar) }}" class="img-main">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                                        Tidak ada gambar
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- TEKS --}}
                        <div class="col-md-6">

                            <span class="badge bg-light text-dark mb-3 px-3 py-2">
                                {{ $materi->kategori ?? 'Micro Skill' }}
                            </span>

                            <h2 class="fw-bold mb-3">
                                {{ $materi->judul }}
                            </h2>

                            {{-- DESKRIPSI --}}
                            <p class="deskripsi-text mb-4">
                                {{ $materi->deskripsi }}
                            </p>

                            {{-- VIDEO --}}
                            @if($materi->link_video)
                            <div class="video-card mb-4">

                                <div class="video-title">
                                    🎬 Video Pembelajaran
                                </div>

                                <a href="{{ $materi->link_video }}"
                                   target="_blank"
                                   class="btn-video-detail">
                                   ▶ Tonton Video di YouTube
                                </a>

                            </div>
                            @endif

                            {{-- TOMBOL --}}
                            <div class="d-flex gap-3">

                                @if ($materi->file)
                                    <button class="btn btn-baca-detail px-4"
                                            id="btnBaca"
                                            data-bs-toggle="modal"
                                            data-bs-target="#pdfModal">
                                        Baca Materi
                                    </button>
                                @endif

                                <a href="{{ route('materi.quiz.user', $materi->id) }}"
                                   id="quizButton"
                                   class="btn btn-quiz-detail px-4">
                                    Mulai Quiz
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</section>


{{-- MODAL PDF --}}
@if ($materi->file)
<div class="modal fade modal-blur" id="pdfModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">

            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="modal-title fw-bold">{{ $materi->judul }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-4 pb-4">

                <div class="pdf-wrapper">

                    <iframe
                    src="{{ asset('uploads/materi/'.$materi->file) }}#toolbar=0&navpanes=0&scrollbar=1&view=FitH"
                    style="width:100%; height:90vh; border:none;">
                    </iframe>

                </div>

            </div>

        </div>
    </div>
</div>
@endif


{{-- STYLE --}}
<style>

.image-box{
    height:380px;
    border-radius:16px;
    overflow:hidden;
}

.img-main{
    width:100%;
    height:100%;
    object-fit:cover;
}

.deskripsi-text{
    text-align:justify;
    line-height:1.8;
    color:#555;
}

.btn-baca-detail{
    background-color:#0f3a5f;
    color:#fff;
    border-radius:10px;
    font-weight:600;
}

.btn-baca-detail:hover{
    background:#0b2a45;
}

.btn-quiz-detail{
    background:#198754;
    color:#fff;
    border-radius:10px;
    font-weight:600;
    opacity:0.5;
    pointer-events:none;
}

.btn-quiz-detail.active{
    opacity:1;
    pointer-events:auto;
}

.video-title{
    font-weight:600;
    font-size:14px;
    color:#0f3a5f;
    margin-bottom:10px;
}

.video-card{
    border:2px dashed #cfd6e4;
    border-radius:14px;
    padding:18px 20px;
    background:#f9fbff;
}

.btn-video-detail{
    display:inline-block;
    background:#ffffff;
    border:1px solid #d8dfea;
    padding:10px 18px;
    border-radius:10px;
    text-decoration:none;
    color:#0f3a5f;
    font-weight:500;
    transition:0.3s;
}

.btn-video-detail:hover{
    background:#0f3a5f;
    color:#ffffff;
}

.pdf-wrapper{
    height:90vh;
    width:100%;
    background:white;
    border-radius:12px;
    padding:0;
    overflow:auto;
}

</style>


{{-- SCRIPT --}}
<script>

document.addEventListener("DOMContentLoaded", function () {

    const btnBaca = document.getElementById("btnBaca");
    const quizBtn = document.getElementById("quizButton");

    const materiId = "{{ $materi->id }}";
    const userId = "{{ auth()->id() }}";

    const storageKey = "materi_dibaca_" + userId + "_" + materiId;

    quizBtn.classList.remove("active");

    if(localStorage.getItem(storageKey) === "true"){
        quizBtn.classList.add("active");
    }

    if(btnBaca){
        btnBaca.addEventListener("click", function(){

            localStorage.setItem(storageKey,"true");

            quizBtn.classList.add("active");

        });
    }

});

</script>

@endsection