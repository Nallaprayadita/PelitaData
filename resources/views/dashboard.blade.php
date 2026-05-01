<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Pelita Data</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root{
    --bapperda-blue:#0a284f;
}

body{
scroll-behavior:smooth;
padding-top:70px;
}

.navbar{
background:var(--bapperda-blue);
}
.navbar a{color:white!important;}

.dropdown-menu{
background:var(--bapperda-blue);
border:none;
}
.dropdown-item:hover{
background:#081f3a;
}

.section-blue{
background:#f0f6ff;
}

.card{
border:none;
border-radius:12px;
transition:.3s;
}
.card:hover{
transform:translateY(-8px);
}

/* THEME */
.badge-bapperda{
background:var(--bapperda-blue)!important;
color:white;
}
.btn-bapperda{
background:var(--bapperda-blue);
color:white;
border:none;
}
.btn-bapperda:hover{
background:#081f3a;
color:white;
}
.text-bapperda{
color:var(--bapperda-blue);
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">

<a class="navbar-brand text-white" href="/">
<img src="{{ asset('assets/img/logo-bapperida.png') }}" width="40">
<span class="ms-2 fw-semibold">Pelita Data</span>
</a>

<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
<i class="bi bi-list text-white fs-3"></i>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav mx-auto">

<li class="nav-item">
<a class="nav-link" href="#home">Beranda</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/literasi-data">Literasi Data</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/profil">Pencapaian Data</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ url('/') }}#kontak">Kontak</a>
</li>

</ul>


<div class="d-flex align-items-center">

    @if(Auth::check())
        <span class="text-white me-2 fw-bold fs-5">
            Selamat datang, {{ Auth::user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
    @endif

</div>

</div>
</div>
</nav>

<!-- HERO -->
<section id="home" style="
background:linear-gradient(rgba(10,40,79,0.82), rgba(10,40,79,0.82)),
url('{{ asset('assets/img/hero-bontang.jpg') }}');
background-size:cover;
background-position:center;
padding:140px 0;
color:white;">

<div class="container text-center">

<img src="{{ asset('assets/img/logo-bapperida.png') }}" width="90" class="mb-3">

<h1 class="fw-bold">Pelita Data</h1>

<p class="mt-3 col-md-8 mx-auto">
Platform pembelajaran ASN Kota Bontang sebagai pusat edukasi, informasi, dan literasi data dalam mendukung implementasi Satu Data Indonesia.
</p>

</div>
</section>


<!-- ================= MICRO SKILL + KALENDER ================= -->
<section class="py-5" style="background:#f5f7fb;">
<div class="container">

<div class="row g-3 align-items-start">

    <!-- ================= KIRI ================= -->
    <div class="col-lg-8">

        <h4 class="fw-bold mb-4 text-center micro-title-anim">
            Micro Skill Literasi Data
        </h4>

        <style>
        .micro-card{
            background:#ffffff;
            border-radius:16px;
            box-shadow:0 8px 20px rgba(0,0,0,.08);
            overflow:hidden;
            transition:.25s ease;
            height:100%;
            text-decoration:none;
            color:inherit;
            display:block;
        }
        .micro-card:hover{
            transform:translateY(-4px);
            box-shadow:0 14px 32px rgba(0,0,0,.12);
        }
        .micro-img{
            aspect-ratio:18/11;
            overflow:hidden;
        }
        .micro-img img{
            width:100%;
            height:100%;
            object-fit:cover;
        }
        .micro-title{
            padding:13px;
            font-size:16px;
            font-weight:700;
        }

        .micro-anim{
            opacity:0;
            transform:scale(.9) translateY(40px);
            transition:all .6s ease;
        }
        .micro-anim.active{
            opacity:1;
            transform:scale(1) translateY(0);
        }

        .micro-title-anim{
            opacity:0;
            transform:translateY(-20px);
            transition:.6s ease;
        }
        .micro-title-anim.active{
            opacity:1;
            transform:translateY(0);
        }

        .kalender-col{
            display:flex;
            justify-content:flex-end;
        }

        .calendar-wrapper{
            width:360px;
            position: sticky;
            top: 90px;
        }
        </style>

        <div class="row g-3">

        @foreach($materi->take(6) as $index => $m)
        <div class="col-md-6 col-lg-4 micro-anim"
             style="transition-delay: {{ $index * 0.1 }}s;">

            <a href="{{ route('literasi.data') }}#materi-{{ $m->id }}"
               class="micro-card">

                <div class="micro-img">
                    <img src="{{ asset('uploads/materi/'.$m->gambar) }}">
                </div>

                <div class="micro-title">
                    {{ Str::limit($m->judul, 55) }}
                </div>

            </a>

        </div>
        @endforeach

        </div>

    </div>

    <!-- ================= KANAN ================= -->
    <div class="col-lg-4 kalender-col">

        <div class="calendar-wrapper">

            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h5 class="fw-bold mb-3">Kalender</h5>

                <div class="calendar-box">

                    <div class="calendar-header">
                        <h4 id="monthYear"></h4>
                        <small id="todayText"></small>
                    </div>

                    <div class="calendar-days">
                        <div>Sen</div>
                        <div>Sel</div>
                        <div>Rab</div>
                        <div>Kam</div>
                        <div>Jum</div>
                        <div>Sab</div>
                        <div>Min</div>
                    </div>

                    <div class="calendar-dates" id="calendarDates"></div>

                </div>

            </div>

        </div>

    </div>

</div>
</div>
</section>

<style>
/* GRID 3 KE SAMPING + CENTER */
.akses-grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:5px;

   max-width:100%;
margin:0;
}

/* CARD */
.akses-card{
    background:#ffffff;
    border:1px solid #e3eaf3;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 26px rgba(10,40,79,.08);
    transition:.25s ease;

    aspect-ratio: 1 / 1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.akses-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 40px rgba(10,40,79,.15);
}

/* ICON */
.akses-icon{
    width:65px;
    height:65px;
    border-radius:16px;
    background:linear-gradient(135deg,#0a3d6f,#0f5ea8);
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:12px;
}

.akses-icon i{
    font-size:28px;
    color:#fff;
}

/* TEXT */
.akses-card h5{
    font-size:16px;
    font-weight:700;
    color:#0a284f;
}

.akses-grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:15px;
    width:100%; 
}


/* ================= KALENDER ================= */
.calendar-box{
    background:#ffffff;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    overflow:hidden;

    width: 320px; /* ukuran fix */
    aspect-ratio: 1 / 1;
    display:flex;
    flex-direction:column;
}

/* HEADER */
.calendar-header{
    background:linear-gradient(135deg,#0a3d6f,#0f5ea8);
    color:white;
    padding:10px;
    text-align:center;
}

.calendar-header h4{
    font-size:15px;
    margin:0;
}

.calendar-header small{
    font-size:11px;
}

/* HARI */
.calendar-days{
    display:grid;
    grid-template-columns: repeat(7,1fr);
    text-align:center;
    font-size:12px;
    padding:4px;
}

/* TANGGAL */
.calendar-dates{
    flex:1;
    display:grid;
    grid-template-columns: repeat(7,1fr);
    gap:3px;
    padding:6px;
}

.calendar-dates div{
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    border-radius:6px;
    cursor:pointer;
}

.calendar-dates div:hover{
    background:#e7f1ff;
}

.today{
    background:#0f5ea8;
    color:white;
    font-weight:bold;
}



</style>

<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function(){

    const datesContainer = document.getElementById("calendarDates");
    const monthYear = document.getElementById("monthYear");
    const todayText = document.getElementById("todayText");

    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth();

    const months = [
        "JANUARI","FEBRUARI","MARET","APRIL","MEI","JUNI",
        "JULI","AGUSTUS","SEPTEMBER","OKTOBER","NOVEMBER","DESEMBER"
    ];

    monthYear.innerText = months[month] + " " + year;
    todayText.innerText = now.toDateString();

    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();

    for(let i=0;i<firstDay;i++){
        datesContainer.innerHTML += "<div></div>";
    }

    for(let d=1; d<=lastDate; d++){
        let isToday = d === now.getDate() ? "today" : "";
        datesContainer.innerHTML += `<div class="${isToday}">${d}</div>`;
    }

});
</script>




<!-- ================= SCRIPT ANIMASI ================= -->
<script>
document.addEventListener("DOMContentLoaded", function(){

    const items = document.querySelectorAll(".micro-anim");
    const title = document.querySelector(".micro-title-anim");

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add("active");
            }
        });
    }, { threshold: 0.2 });

    items.forEach(item => observer.observe(item));

    if(title){
        observer.observe(title);
    }

});
</script>

<!-- banner -->
</script>
<style>
.hero-informasi{
    background:linear-gradient(135deg,#0a284f,#123b6f);
    color:#ffffff;
    padding:90px 20px;
    text-align:center;
}

.hero-badge{
    display:inline-block;
    background:rgba(255,255,255,.15);
    padding:6px 18px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    margin-bottom:16px;
}

.hero-title{
    font-size:36px;
    font-weight:800;
    margin-bottom:14px;
}

.hero-desc{
    font-size:17px;
    line-height:1.6;
    max-width:900px;
    margin:0 auto;
    color:#e6efff;
}

/* ===== ANIMASI HERO (KHUSUS) ===== */
.hero-anim{
    opacity:0;
    transform:translateY(30px);
    transition:all .7s ease;
}

.hero-zoom{
    opacity:0;
    transform:scale(.9);
    transition:all .8s ease;
}

.hero-anim.active,
.hero-zoom.active{
    opacity:1;
    transform:translateY(0) scale(1);
}
</style>

<section class="hero-informasi">
<div class="container">

    <!-- BADGE KECIL -->
    <div class="hero-badge hero-anim">E-Learning </div>

    <!-- JUDUL UTAMA -->
    <h1 class="hero-title hero-zoom">
        Pusat Pembelajaran Literasi Data
    </h1>

    <!-- DESKRIPSI -->
    <p class="hero-desc hero-anim">
        Platform pembelajaran berbasis web yang disediakan oleh BAPPERIDA
        untuk mendukung peningkatan pemahaman literasi data dalam perencanaan,
        pengelolaan, dan pengambilan keputusan pembangunan daerah.
    </p>

</div>
</section>

<!-- SCRIPT ANIMASI HERO -->
<script>
window.addEventListener('load', ()=>{
    const badge = document.querySelector('.hero-badge');
    const title = document.querySelector('.hero-title');
    const desc = document.querySelector('.hero-desc');

    setTimeout(()=> badge.classList.add('active'), 200);
    setTimeout(()=> title.classList.add('active'), 500);
    setTimeout(()=> desc.classList.add('active'), 800);
});
</script>

<!-- ================= END HERO INFORMASI ================= -->



<!-- ================= AKSES LAYANAN ================= -->
<style>

.akses-wrapper{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:50px;
    max-width:1200px;
    margin:0 auto;
}

/* GAMBAR KIRI */

.akses-left{
    opacity:0;
    transform:translateX(-80px);
    transition:1s;
}

.akses-left.show{
    opacity:1;
    transform:translateX(0);
}

.akses-left img{
    width:500px;
    max-width:500%;
}

/* KONTEN KANAN */

.akses-right{
    flex:1;
}

/* GRID */

.akses-grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:30px;
    max-width:850px;
    margin:0 auto;
}

/* CARD */

.akses-card{
    background:#ffffff;
    border-radius:20px;
    padding:25px 15px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);

    opacity:0;
    transform:translateY(40px);
    transition:0.8s;
}

.akses-card.show{
    opacity:1;
    transform:translateY(0);
}

.akses-card:hover{
    transform:translateY(-8px) scale(1.04);
    box-shadow:0 20px 45px rgba(0,0,0,0.15);
}

/* ICON WRAP */

.akses-icon-wrap{
    width:110px;
    height:110px;
    margin:0 auto 15px;
    border-radius:50%;
    border:2px dashed #d1d5db;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ICON */

.akses-icon{
    width:75px;
    height:75px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
}

.akses-icon img{
    width:70px;
    height:70px;
    object-fit:contain;
    transition:.4s;
}

.akses-card:hover .akses-icon img{
    transform:scale(1.15) rotate(6deg);
}

/* TEXT */

.akses-card h5{
    font-size:16px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:4px;
}

.akses-card p{
    font-size:13px;
    color:#6b7280;
    margin:0;
}

/* TITLE */

.akses-title{
    text-align:center;
    margin-bottom:25px;
}

.akses-title small{
    display:block;
    color:#f59e0b;
    font-weight:600;
    margin-bottom:5px;
}

.akses-title h4{
    font-weight:800;
    color:#111827;
}

</style>


<div class="container">
<section class="py-5">

<div class="akses-wrapper">

<!-- KIRI -->
<div class="akses-left">
<img src="{{ asset('assets/img/about.svg') }}">
</div>

<!-- KANAN -->
<div class="akses-right">

<div class="akses-title">
<small> LAYANAN </small>
<h4>Akses Layanan</h4>
</div>

<div class="akses-grid">

<!-- BAPPERIDA -->
<a href="https://bapperida.bontangkota.go.id/" class="text-decoration-none">
<div class="akses-card">
<div class="akses-icon-wrap">
<div class="akses-icon">
<img src="{{ asset('assets/img/logo-bapperida.png') }}">
</div>
</div>
<h5>BAPPERIDA</h5>
<p>Website resmi</p>
</div>
</a>

<!-- PETA KITA -->
<a href="https://petakita.bontangkota.go.id/" class="text-decoration-none">
<div class="akses-card">
<div class="akses-icon-wrap">
<div class="akses-icon">
<img src="https://cdn-icons-png.flaticon.com/512/854/854878.png">
</div>
</div>
<h5>PETA KITA</h5>
<p>Portal geospasial</p>
</div>
</a>

<!-- PPID -->
<a href="https://share.google/cwy9tDqHp8PerWzCp" class="text-decoration-none">
<div class="akses-card">
<div class="akses-icon-wrap">
<div class="akses-icon">
<img src="{{ asset('assets/img/satu-data.png') }}">
</div>
</div>
<h5>PPID</h5>
<p>Info publik</p>
</div>
</a>

</div>
</div>
</div>
</section>
</div>


<!-- ================= SCRIPT ANIMASI ================= -->

<script>

function revealAkses(){

let elements = document.querySelectorAll('.akses-card, .akses-left');

let windowHeight = window.innerHeight;

elements.forEach(el => {

let elementTop = el.getBoundingClientRect().top;

if(elementTop < windowHeight - 100){

el.classList.add('show');

}

});

}

window.addEventListener('scroll', revealAkses);

</script>

<!-- ================= TESTIMONI ================= -->
<style>

.testimoni-section{
background:#ffffff;
}

/* CARD */
.testimoni-card{
background:#f4f8ff;
border-radius:20px;
padding:32px 28px;
box-shadow:0 10px 26px rgba(10,40,79,.08);
height:100%;
transition:all .25s ease;
}

.testimoni-card:hover{
transform:translateY(-6px);
box-shadow:0 18px 42px rgba(10,40,79,.15);
}

/* TEKS TESTI */
.testimoni-text{
font-size:16px;
color:#475569;
line-height:1.7;
min-height:80px;
}

/* GARIS */
.testimoni-line{
width:50px;
height:3px;
background:#0a284f;
border-radius:3px;
margin:14px auto;
}

/* NAMA */
.testimoni-name{
font-weight:700;
font-size:17px;
color:#0a284f;
}

/* ROLE */
.testimoni-role{
font-size:14px;
color:#6b7280;
}

/* BINTANG */
.star{
font-size:20px;
color:#e5e7eb;
}

.star.active{
color:#fbbf24;
}

/* BUTTON */
.btn-bapperda{
background:linear-gradient(135deg,#ff2d2d,#ff4d4d);
color:#fff;
border:none;
padding:13px 30px;
font-weight:700;
border-radius:8px;
letter-spacing:.4px;
transition:.25s;
box-shadow:0 6px 18px rgba(255,0,0,.25);
text-transform:uppercase;
font-size:13px;
}

.btn-bapperda:hover{
background:linear-gradient(135deg,#e60000,#ff2d2d);
transform:translateY(-2px);
box-shadow:0 10px 22px rgba(255,0,0,.35);
color:#fff;
}

.btn-bapperda::after{
content:" →";
margin-left:6px;
}

</style>


<section class="py-5 testimoni-section">
<div class="container text-center">

<h3 class="fw-bold mb-3">
Kata Mereka yang Sudah Belajar
</h3>

<p class="text-muted mb-5">
Simak pengalaman pengguna setelah mengikuti materi literasi data.
</p>


{{-- TESTIMONI DARI DATABASE --}}
@if(!empty($tanggapan) && count($tanggapan) > 0)

<div class="row g-4 justify-content-center">

@foreach($tanggapan as $t)

<div class="col-md-4">

<div class="testimoni-card">

<p class="testimoni-text mb-3">
“{{ $t->pesan }}”
</p>

<!-- BINTANG -->
<div class="mb-2">

@for($i = 1; $i <= 5; $i++)

<span class="star {{ $i <= $t->rating ? 'active' : '' }}">
★
</span>

@endfor

</div>

<div class="testimoni-line"></div>

<h6 class="testimoni-name mb-1">
{{ $t->nama }}
</h6>

<div class="testimoni-role">
Pengguna
</div>

</div>

</div>

@endforeach

</div>

@else

<p class="text-muted">Belum ada tanggapan.</p>

@endif


<!-- TOMBOL -->
<div class="text-center mt-5">

<button class="btn btn-bapperda px-4"
data-bs-toggle="modal"
data-bs-target="#modalTanggapan">

Tulis Pengalaman Belajar

</button>

</div>

</div>
</section>



<!-- MODAL TANGGAPAN -->
<div class="modal fade modal-zoom" id="modalTanggapan" tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content rounded-4">

<div class="modal-header">

<h5 class="modal-title fw-bold">
Tulis Pengalaman Belajar
</h5>

<button type="button" class="btn-close" data-bs-dismiss="modal"></button>

</div>


<div class="modal-body">

<form action="{{ route('tanggapan.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Nama</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>


<div class="mb-3">

<label class="form-label">Pesan</label>

<textarea name="pesan"
class="form-control"
rows="4"
required></textarea>

</div>


<div class="mb-3">

<label class="form-label">Rating</label>

<select name="rating"
class="form-control"
required>

<option value="5">★★★★★ (Sangat Baik)</option>
<option value="4">★★★★☆ (Baik)</option>
<option value="3">★★★☆☆ (Cukup)</option>
<option value="2">★★☆☆☆ (Kurang)</option>
<option value="1">★☆☆☆☆ (Buruk)</option>

</select>

</div>


<button type="submit"
class="btn btn-bapperda w-100">

Tulis Pengalaman Belajar

</button>

</form>

</div>

</div>

</div>

</div>

<!-- CSS ANIMASI MODAL -->
<style>
.modal-zoom .modal-dialog {
    transform: scale(0.8);
    opacity: 0;
    transition: all 0.3s ease;
}

.modal-zoom.show .modal-dialog {
    transform: scale(1);
    opacity: 1;
}
</style>
<!-- ================= END TESTIMONI ================= -->



<!-- ================= KOTAK KONTAK ================= -->
<style>
/* ICON KOTAK DASHBOARD */
.kontak-icon{
    width:48px;
    height:48px;
    border-radius:12px;
    background:linear-gradient(135deg,#0a3d6f,#0f5ea8);
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 6px 16px rgba(15,94,168,.35);
}

.kontak-icon i{
    color:#ffffff;
    font-size:22px;
}
</style>
<!-- ================= KONTAK ================= -->
<section id="kontak" class="py-5 section-blue">
<div class="container text-center pt-4 pb-5">

<div class="row">
<div class="col-lg-8 mx-auto">
<h3 class="fw-bold lh-2 mb-3 reveal">KONTAK KAMI</h3>
<p class="lead reveal">
Hubungi Sekretariat Satu Data BAPPERDA Kota Bontang untuk informasi lebih lanjut atau permohonan data.
</p>
</div>
</div>

<div class="row align-items-start text-start g-5 pt-4 pb-5">

<!-- MAPS -->
<div class="col-lg-7 reveal-left">
<iframe
src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15958.96496404936!2d117.4682022!3d0.1322186!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x320df1c7e2e7e9e7%3A0x3039d80b220e6e0!2sBontang%2C%20Kota%20Bontang%2C%20Kalimantan%20Timur!5e0!3m2!1sid!2sid!4v1710000000000!5m2!1sid!2sid"
class="rounded-4 shadow-sm"
width="100%"
height="410"
style="border:0;"
allowfullscreen=""
loading="lazy"
referrerpolicy="no-referrer-when-downgrade">
</iframe>
</div>

<div class="col-lg-5 reveal-right">
<div class="card h-100 border-0 rounded-4 shadow-sm">
<div class="card-body p-4 pb-0">

<div class="d-flex py-2">
<div class="flex-shrink-0">
    <div class="kontak-icon">
        <i class="bi bi-geo-alt"></i>
    </div>
</div>
<div class="flex-grow-1 ms-3">
<h5 class="mb-1">Alamat</h5>
<p>
Graha Taman Praja Blok 4 Lantai 1,<br>
Jl. Moch. Roem, Bontang Lestari,<br>
Kota Bontang, Kalimantan Timur
</p>
</div>
</div>

<hr class="mt-0">

<div class="d-flex py-2">
<div class="flex-shrink-0">
    <div class="kontak-icon">
        <i class="bi bi-telephone"></i>
    </div>
</div>
<div class="flex-grow-1 ms-3">
<h5 class="mb-1">Telepon</h5>
<p>(0548) 123456</p>
</div>
</div>

<hr class="mt-0">

<div class="d-flex py-2">
<div class="flex-shrink-0">
    <div class="kontak-icon">
        <i class="bi bi-envelope"></i>
    </div>
</div>
<div class="flex-grow-1 ms-3">
<h5 class="mb-1">Email</h5>
<p>satudatabontang@gmail.com</p>
</div>
</div>

<hr class="mt-0">

<div class="d-flex py-2">
<div class="flex-shrink-0">
    <div class="kontak-icon">
        <i class="bi bi-clock"></i>
    </div>
</div>
<div class="flex-grow-1 ms-3">
<h5 class="mb-1">Jam Kerja</h5>
<p>Senin - Jumat, 08.00 - 16.00 WITA</p>
</div>
</div>

</div>
</div>
</div>

</div>
</div>
</section>

<!-- ================= CSS ANIMASI ================= -->
<style>
/* animasi dasar */
.reveal,
.reveal-left,
.reveal-right{
    opacity:0;
    transform:translateY(40px);
    transition:all 0.8s ease;
}

.reveal-left{
    transform:translateX(-60px);
}

.reveal-right{
    transform:translateX(60px);
}

.reveal.active,
.reveal-left.active,
.reveal-right.active{
    opacity:1;
    transform:translate(0,0);
}
</style>

<!-- ================= SCRIPT ANIMASI SCROLL ================= -->
<script>
const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

const observer = new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting){
            entry.target.classList.add('active');
        }
    });
},{
    threshold:0.2
});

reveals.forEach(el=>{
    observer.observe(el);
});
</script>

<!-- ================= DAMPAK / CAPAIAN ================= -->
<style>

.dampak-card{
    background:#ffffff;
    border-radius:18px;
    padding:26px 22px 24px;
    box-shadow:0 12px 28px rgba(10,40,79,.10);
    height:100%;
}

.dampak-blue{ background:#f4f8ff; }
.dampak-sky{ background:#f3f8fd; }
.dampak-teal{ background:#f2f9ff; }
.dampak-yellow{ background:#f4f8ff; }

.dampak-icon{
    width:52px;
    height:52px;
    border-radius:14px;
    background:linear-gradient(135deg,#0a3d6f,#0f5ea8);
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:14px;
    box-shadow:0 6px 18px rgba(15,94,168,.35);
}

.dampak-icon i{
    font-size:24px;
    color:#ffffff;
}

.dampak-angka{
    font-size:30px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:6px;
}

.dampak-line{
    width:46px;
    height:3px;
    background:#0a284f;
    border-radius:2px;
    margin-bottom:10px;
}

.dampak-judul{
    font-weight:700;
    color:#0a284f;
    margin-bottom:6px;
}

.dampak-desc{
    font-size:14px;
    color:#475569;
    line-height:1.5;
}

/* ====== ANIMASI KHUSUS DAMPAK ====== */
.dampak-reveal{
    opacity:0;
    transform:translateY(50px);
    transition:all .7s ease;
}

.dampak-reveal.active{
    opacity:1;
    transform:translateY(0);
}
</style>

<section class="dampak-section py-5">
<div class="container">

    <!-- JUDUL -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center dampak-reveal">
            <h3 class="fw-bold mb-2">
                Dampak Nyata dari <span style="color:#0a284f;">E-Learning </span>
            </h3>
            <p class="text-muted mb-0">
                Ringkasan capaian dan aktivitas pembelajaran literasi data.
            </p>
        </div>
    </div>

    <!-- CARD -->
    <div class="row g-4">

        <div class="col-md-3 col-sm-6">
            <div class="dampak-card dampak-blue dampak-reveal">
                <div class="dampak-icon"><i class="bi bi-people"></i></div>
                <div class="dampak-angka" data-target="1200">0</div>
                <div class="dampak-line"></div>
                <div class="dampak-judul">Peserta Terdaftar</div>
                <div class="dampak-desc">Pengguna yang mengikuti program literasi data.</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="dampak-card dampak-sky dampak-reveal">
                <div class="dampak-icon"><i class="bi bi-journal-text"></i></div>
                <div class="dampak-angka" data-target="12">0</div>
                <div class="dampak-line"></div>
                <div class="dampak-judul">Materi Pembelajaran</div>
                <div class="dampak-desc">Modul literasi data yang tersedia di sistem.</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="dampak-card dampak-teal dampak-reveal">
                <div class="dampak-icon"><i class="bi bi-ui-checks"></i></div>
                <div class="dampak-angka" data-target="850">0</div>
                <div class="dampak-line"></div>
                <div class="dampak-judul">Kuis Diselesaikan</div>
                <div class="dampak-desc">Kuis evaluasi yang telah dikerjakan peserta.</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="dampak-card dampak-yellow dampak-reveal">
                <div class="dampak-icon"><i class="bi bi-award"></i></div>
                <div class="dampak-angka" data-target="430">0</div>
                <div class="dampak-line"></div>
                <div class="dampak-judul">Sertifikat Terbit</div>
                <div class="dampak-desc">Sertifikat kelulusan yang telah diterbitkan.</div>
            </div>
        </div>

    </div>
</div>
</section>

<!-- ====== SCRIPT ANIMASI DAMPAK ====== -->
<script>
const dampakItems = document.querySelectorAll('.dampak-reveal');
const dampakObserver = new IntersectionObserver(entries=>{
    entries.forEach((entry,index)=>{
        if(entry.isIntersecting){
            setTimeout(()=>{
                entry.target.classList.add('active');
                const angka = entry.target.querySelector('.dampak-angka');
                if(angka && !angka.classList.contains('done')){
                    angka.classList.add('done');
                    const target = +angka.dataset.target;
                    let count = 0;
                    const step = Math.ceil(target / 40);
                    const interval = setInterval(()=>{
                        count += step;
                        if(count >= target){
                            angka.innerText = target + '+';
                            clearInterval(interval);
                        }else{
                            angka.innerText = count;
                        }
                    }, 25);
                }
            }, index * 120);
        }
    });
},{ threshold:0.2 });

dampakItems.forEach(el=>dampakObserver.observe(el));
</script>
<!-- ================= END DAMPAK ================= -->