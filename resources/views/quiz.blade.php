@extends('layouts.app')

@section('content')

<div class="container quiz-container py-5">

<h3 class="fw-bold mb-4">
Quiz Materi: 
<span class="dashboard-text">{{ $materi->judul }}</span>
</h3>

<form method="POST" action="{{ route('materi.quiz.submit', $materi->id) }}">
@csrf

@forelse ($quizzes as $quiz)

<div class="quiz-card mb-4">

<div class="quiz-question">
{{ $loop->iteration }}. {{ $quiz->pertanyaan }}
</div>

<div class="mt-3">

@foreach (['a','b','c','d'] as $opsi)

<label class="opsi-item">

<input
type="radio"
name="jawaban[{{ $quiz->id }}]"
value="{{ $opsi }}"
required>

<span class="opsi-text">
<b>{{ strtoupper($opsi) }}.</b>
{{ $quiz->{'opsi_'.$opsi} }}
</span>

</label>

@endforeach

</div>

</div>

@empty

<div class="alert alert-warning">
Quiz untuk materi ini belum tersedia.
</div>

@endforelse


@if($quizzes->count())

<div class="text-end mt-4">

<button type="submit" class="btn btn-dashboard">
<i class="bi bi-send"></i> Kirim Jawaban
</button>

<a href="{{ route('literasi.data') }}" class="btn btn-secondary">
Kembali
</a>

</div>

@endif

</form>

</div>


<style>

/* CONTAINER LEBIH RAPI */
.quiz-container{
max-width:850px;
margin:auto;
}

/* CARD QUIZ */
.quiz-card{
background:#ffffff;
padding:25px;
border-radius:12px;
border:1px solid #e5e7eb;
transition:0.25s;
}

.quiz-card:hover{
border-color:#d1d5db;
}

/* PERTANYAAN */
.quiz-question{
font-weight:600;
font-size:17px;
color:#111827;
margin-bottom:10px;
}

/* OPSI JAWABAN */
.opsi-item{
display:flex;
align-items:flex-start;
gap:10px;
padding:12px 14px;
border:1px solid #e5e7eb;
border-radius:10px;
margin-bottom:10px;
cursor:pointer;
transition:0.2s;
background:#ffffff;
}

.opsi-item:hover{
background:#f8fafc;
border-color:#0f2a44;
}

/* RADIO */
.opsi-item input{
margin-top:3px;
transform:scale(1.1);
cursor:pointer;
}

/* TEXT OPSI */
.opsi-text{
font-size:15px;
color:#374151;
}

/* WARNA TEXT DASHBOARD */
.dashboard-text{
color:#0f2a44 !important;
}

/* TOMBOL DASHBOARD */
.btn-dashboard{
background:#0f2a44 !important;
color:#ffffff !important;
border:none !important;
padding:10px 26px;
border-radius:8px;
font-weight:600;
}

.btn-dashboard:hover{
background:#0b1f34 !important;
color:white !important;
}

</style>

@endsection