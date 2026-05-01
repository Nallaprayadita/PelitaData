@extends('layouts.app')

@section('content')
<div class="container mt-5">

<div class="card shadow-lg rounded-4 p-5 text-center border-0 result-card">

<!-- ICON -->
<div class="trophy mb-3">
<i class="bi bi-trophy-fill"></i>
</div>

<h3 class="fw-semibold mb-4">Hasil Quiz</h3>

<!-- SCORE CIRCLE -->
<div class="score-circle mb-4">
<span id="scoreNumber">0</span>
</div>

<!-- PROGRESS -->
<div class="progress custom-progress mx-auto mb-4">
<div id="scoreBar" class="progress-bar"></div>
</div>

@if ($status === 'lulus')

<div class="success-box mt-3">
<strong>SELAMAT!</strong><br>
Kamu dinyatakan <strong>LULUS</strong>
</div>

<a href="{{ route('sertifikat.download', $materiId) }}"
class="btn btn-sertifikat mt-4">
<i class="bi bi-award"></i> Download Sertifikat
</a>

@else

<div class="alert alert-danger mt-3">
Kamu <strong>BELUM LULUS</strong><br>
Nilai belum mencapai KKM (70)
</div>

<a href="{{ route('materi.quiz.user', $materiId) }}"
class="btn btn-warning mt-3 px-4">
Ulangi Quiz
</a>

@endif

<div class="mt-4">
<a href="{{ route('dashboard') }}" class="btn btn-secondary px-4">
Kembali ke Dashboard
</a>
</div>

</div>

</div>


<style>

/* CARD */
.result-card{
background:linear-gradient(145deg,#ffffff,#f1f6ff);
}

/* TROPHY */
.trophy{
font-size:40px;
color:#f59e0b;
}

/* SCORE CIRCLE */
.score-circle{
width:120px;
height:120px;
border-radius:50%;
background:#0f2a44;
color:white;
display:flex;
align-items:center;
justify-content:center;
font-size:42px;
font-weight:bold;
margin:auto;
position:relative;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* GARIS PUTUS PUTUS LUAR */
.score-circle::before{
content:"";
position:absolute;
width:150px;
height:150px;
border-radius:50%;
border:3px dashed #cbd5e1;
top:50%;
left:50%;
transform:translate(-50%,-50%);
}

/* SUCCESS BOX */
.success-box{
background:linear-gradient(135deg,#e6f7ee,#d1fae5);
border-radius:12px;
padding:18px;
border:1px solid #a7f3d0;
font-weight:500;
}

/* PROGRESS */
.custom-progress{
width:70%;
height:16px;
background:#e9f1ff;
border-radius:20px;
overflow:hidden;
}

.progress-bar{
width:0%;
height:100%;
background:linear-gradient(90deg,#0f2a44,#2b6cb0);
border-radius:20px;
transition:width 1.5s ease;
}

/* BUTTON SERTIFIKAT */
.btn-sertifikat{
background:linear-gradient(90deg,#16a34a,#22c55e);
color:white;
padding:12px 26px;
font-weight:600;
border-radius:10px;
border:none;
box-shadow:0 6px 20px rgba(0,0,0,0.15);
}

.btn-sertifikat:hover{
background:linear-gradient(90deg,#15803d,#16a34a);
color:white;
}

</style>


<script>
document.addEventListener("DOMContentLoaded", function(){

let finalScore = {{ $nilai }};
let current = 0;

let scoreNumber = document.getElementById("scoreNumber");
let scoreBar = document.getElementById("scoreBar");

let interval = setInterval(() => {

current++;
scoreNumber.innerText = current;
scoreBar.style.width = current + "%";

if(current >= finalScore){
clearInterval(interval);
}

},15);

});
</script>

@endsection