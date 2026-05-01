@extends('layouts.app')

@section('content')

<div class="profil-bg">

<div class="container py-4">

{{-- ================= HERO PROFILE ================= --}}
<div class="profile-hero p-5 px-5 py-4 mb-5">
<div class="row align-items-center">

{{-- FOTO --}}
<div class="col-md-3 text-center">

<div class="position-relative d-inline-block">

<img src="{{ auth()->user()->foto 
? asset('storage/foto/'.auth()->user()->foto) 
: 'https://ui-avatars.com/api/?name='.auth()->user()->name.'&background=0f3a5f&color=fff&size=200' }}"
class="rounded-circle profile-avatar">

<label for="inputFoto" class="edit-icon">📷</label>

</div>

<form action="{{ route('profil.foto') }}" method="POST" enctype="multipart/form-data">
@csrf
<input type="file" name="foto" id="inputFoto" hidden
onchange="this.form.submit()" required>
</form>

</div>


{{-- DATA USER --}}
<div class="col-md-4">

<h3 class="fw-bold mb-1">{{ auth()->user()->name }}</h3>
<p class="text-muted mb-2">{{ auth()->user()->email }}</p>

<div class="biodata">
<p><strong>Status:</strong> Aktif</p>
</div>

</div>


{{-- PROGRESS TOTAL --}}
<div class="col-md-5 mt-3 mt-md-0">

<h6 class="mb-2 fw-semibold">Progress Belajar</h6>

@php
$progress = $totalMateri > 0 
? round(($quizDikerjakan / $totalMateri) * 100) 
: 0;
@endphp

<div class="progress custom-progress w-100">

<div class="progress-bar main-progress"
role="progressbar"
style="width: {{ $progress }}%;"
aria-valuenow="{{ $progress }}"
aria-valuemin="0"
aria-valuemax="100">

{{ $progress }}%

</div>

</div>

</div>

</div>
</div>


{{-- MOTIVASI --}}
<div class="alert alert-info mb-5">
🚀 Kamu sudah menyelesaikan <b>{{ $progress }}%</b> pembelajaran. Tetap semangat!
</div>



{{-- ================= STAT CARD ================= --}}
<div class="row g-4 pb-5">

{{-- PROGRESS MATERI --}}
<div class="col-md-7">

<div class="stat-card text-start">

<h6 class="fw-bold mb-3">Progress Materi</h6>

@forelse($materiProgress as $materi)

<div class="materi-item">

<small class="fw-semibold">
{{ $materi['judul'] }}
</small>

<div class="progress custom-progress mt-1">

<div class="progress-bar
@if($materi['progress'] >= 75) success-bar
@elseif($materi['progress'] >= 50) warning-bar
@else danger-bar
@endif"
style="width: {{ $materi['progress'] }}%">

{{ $materi['progress'] }}%

</div>

</div>

</div>

@empty
<p class="text-muted">Belum ada progress</p>
@endforelse

</div>

</div>



{{-- STATUS KELULUSAN --}}
<div class="col-md-5">

<div class="modern-card h-100">

<h5 class="fw-bold mb-3">Status Kelulusan</h5>

<div class="chart-wrapper">
<canvas id="grafikStatus"></canvas>
</div>

</div>

</div>

</div>



{{-- ================= SERTIFIKAT ================= --}}
<div class="row pb-5">
<div class="col-md-12">

<div class="modern-card">


{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

<h4 class="fw-bold">
Sertifikat Saya</span>
</h4>

<div class="position-relative">
<input type="text"
placeholder="Search your course"
style="padding:8px 35px 8px 12px;border-radius:10px;border:1px solid #e5e7eb;">
<span style="position:absolute;right:10px;top:6px;">🔍</span>
</div>

</div>


{{-- SLIDER SERTIFIKAT --}}
<div class="course-slider">

<button class="arrow-btn" onclick="scrollLeft()">‹</button>

<div class="course-scroll" id="courseScroll">

@foreach($materis as $m)

<div class="course-card">

<h6 class="fw-bold mb-2">
{{ $m->judul }}
</h6>

@if(in_array($m->id,$materiSelesai))

<a href="{{ route('sertifikat.download',$m->id) }}"
class="btn btn-success btn-sm w-100">
Download Sertifikat
</a>

@else

<button class="btn btn-secondary btn-sm w-100" disabled>
Belum Tersedia
</button>

@endif

</div>

@endforeach

</div>

<button class="arrow-btn" onclick="scrollRight()">›</button>

</div>

</div>

</div>
</div>


{{-- STYLE SERTIFIKAT --}}
<style>

.course-slider{
background:#eef4ff;
padding:20px;
border-radius:16px;
display:flex;
align-items:center;
gap:10px;
}

.course-scroll{
display:flex;
gap:20px;
overflow-x:auto;
scroll-behavior:smooth;
}

.course-scroll::-webkit-scrollbar{
display:none;
}

.course-card{
background:#fff;
border:1px solid #e5e7eb;
padding:15px;
border-radius:12px;
min-width:220px;
text-align:center;

display:flex;
flex-direction:column;
justify-content:space-between;
height:120px;
}

.arrow-btn{
border:none;
background:#fff;
width:32px;
height:32px;
border-radius:50%;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
cursor:pointer;
}

</style>


{{-- SCRIPT SLIDER --}}
<script>

function scrollLeft(){
document.getElementById('courseScroll').scrollBy({
left:-200,
behavior:'smooth'
});
}

function scrollRight(){
document.getElementById('courseScroll').scrollBy({
left:200,
behavior:'smooth'
});
}

</script>
{{-- ================= STYLE ================= --}}
<style>

.profil-bg{
background:#eef4ff;
width:100%;
min-height:100vh;
padding-top:30px;
padding-bottom:40px;
}

.profile-hero{
background:linear-gradient(135deg,#ffffff,#f3f7fb);
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
padding:35px 30px;
min-height:250px;
}

.profile-avatar{
width:170px;
height:170px;
object-fit:cover;
border:4px solid #fff;
box-shadow:0 6px 16px rgba(0,0,0,0.15);
}

.edit-icon{
position:absolute;
bottom:5px;
right:5px;
background:#0f3a5f;
color:white;
border-radius:50%;
width:32px;
height:32px;
display:flex;
align-items:center;
justify-content:center;
cursor:pointer;
font-size:14px;
}

.stat-card{
background:#fff;
border-radius:18px;
padding:20px;
box-shadow:0 8px 24px rgba(0,0,0,0.06);
max-height:350px;
overflow-y:auto;
}

.modern-card{
background:#fff;
border-radius:18px;
padding:20px;
box-shadow:0 8px 24px rgba(0,0,0,0.06);
text-align:center;
}

.chart-wrapper{
max-width:260px;
margin:auto;
}

.materi-item{
margin-bottom:15px;
}

.custom-progress{
height:28px;
border-radius:20px;
background:#eef3f8;
}

.main-progress{
background:linear-gradient(90deg,#0f3a5f,#1d6fa5);
}

.success-bar{ background:#198754; }
.warning-bar{ background:#f59e0b; }
.danger-bar{ background:#dc3545; }

.progress-bar{
font-size:12px;
display:flex;
align-items:center;
justify-content:center;
transition:width 1s ease;
color:white;
font-weight:600;
}

</style>



{{-- ================= CHART ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikStatus');

new Chart(ctx, {

type: 'doughnut',

data: {

labels: ['Lulus','Tidak Lulus'],

datasets: [{

data: [{{ $lulus ?? 0 }}, {{ $tidakLulus ?? 0 }}],

backgroundColor: [
'#1f5f9c',
'#4a86e8'
],

borderWidth:0

}]

},

options:{
cutout:'65%',
plugins:{
legend:{
position:'top'
}
}
}

});

</script>

@endsection