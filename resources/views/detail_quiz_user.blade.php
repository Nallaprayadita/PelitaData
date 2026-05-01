@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">

<div class="card shadow border-0 rounded-4">
<div class="card-body p-4">

<h3 class="mb-3">
Quiz Materi:
<span class="dashboard-text">{{ $materi->judul }}</span>
</h3>

@if ($quizzes->isEmpty())

<div class="alert alert-warning mt-3">
Belum ada soal quiz untuk materi ini.
</div>

<a href="{{ route('literasi.data') }}" class="btn btn-secondary">
Kembali ke Materi
</a>

@else

<form action="{{ route('materi.quiz.submit', $materi->id) }}" method="POST">
@csrf

@foreach ($quizzes as $index => $quiz)

<div class="card mb-4 shadow-sm">
<div class="card-body">

<p class="fw-bold mb-3">
{{ $index + 1 }}. {{ $quiz->pertanyaan }}
</p>

{{-- OPSI JAWABAN --}}
@foreach (['A','B','C','D'] as $opsi)

@php
$field = 'opsi_' . strtolower($opsi);
@endphp

<div class="form-check mb-2">

<input
class="form-check-input"
type="radio"
name="jawaban[{{ $quiz->id }}]"
value="{{ $opsi }}"
id="quiz{{ $quiz->id }}{{ $opsi }}"
required
>

<label
class="form-check-label"
for="quiz{{ $quiz->id }}{{ $opsi }}"
>

<strong>{{ $opsi }}.</strong>
{{ $quiz->$field }}

</label>

</div>

@endforeach

</div>
</div>

@endforeach


<div class="d-flex gap-2">

<button type="submit" class="btn-dashboard">
Kirim Jawaban
</button>

<a href="{{ route('literasi.data') }}" class="btn btn-secondary">
Kembali
</a>

</div>

</form>

@endif

</div>
</div>

</div>


<style>

/* WARNA TEXT DASHBOARD */
.dashboard-text{
color:#0f2a44;
font-weight:600;
}

/* TOMBOL DASHBOARD */
.btn-dashboard{
background:#0f2a44;
color:white;
border:none;
padding:10px 25px;
border-radius:8px;
font-weight:500;
transition:0.3s;
}

.btn-dashboard:hover{
background:#0b1f34;
color:white;
}

</style>

@endsection