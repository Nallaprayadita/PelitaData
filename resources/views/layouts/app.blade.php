<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title','Pelita Data')</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
html{
scroll-behavior:smooth;
}

/* BODY */
body{
font-family:'Segoe UI',sans-serif;
min-height:100vh;
display:flex;
flex-direction:column;
background:#eef4ff;
}

/* NAVBAR */
.navbar{
background:#0f2a44;
box-shadow:0 2px 10px rgba(0,0,0,.25);
}

.navbar a{
color:#fff !important;
}

/* DROPDOWN */
.navbar .dropdown-menu{
background:rgba(15,42,68,0.95);
border-radius:10px;
padding:10px 0;
border:none;
}

.navbar .dropdown-item{
color:#fff !important;
padding:10px 18px;
}

.navbar .dropdown-item:hover{
background:rgba(255,255,255,.12);
}

/* MAIN CONTENT */
main{
margin-top:90px;
flex:1;
background:#eef4ff;
padding-bottom:40px;
}

/* FOOTER */
footer{
background:#0f2a44;
color:white;
text-align:center;
}

/* SOSMED */
.sosmed a{
color:white;
margin-left:10px;
font-size:20px;
text-decoration:none;
}

.sosmed a:hover{
opacity:0.8;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">

<a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
<img src="{{ asset('assets/img/logo-bapperida.png') }}" width="32" class="me-2">
Pelita Data
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav mx-auto">

<li class="nav-item">
<a class="nav-link" href="{{ url('/') }}">Beranda</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('literasi.data') }}">
Literasi Data
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('profil') }}">
Pencapaian Data
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ url('/') }}#kontak">
Kontak
</a>
</li>

</ul>

{{-- BAGIAN KANAN NAVBAR --}}
<div class="d-flex align-items-center gap-3">

<div class="sosmed">
<a href="https://www.facebook.com/share/17Lfe4GNGb/?mibextid=wwXIfr" target="_blank">
<i class="bi bi-facebook"></i>
</a>

<a href="https://www.instagram.com/ppidbapperidabontang?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank">
<i class="bi bi-instagram"></i>
</a>

<a href="https://share.google/ozbATMS9rJicSsz68" target="_blank">
<i class="bi bi-globe"></i>
</a>
</div>

{{-- LOGIN / USER --}}
@guest
<a href="{{ route('login') }}" class="btn btn-danger">
<i class="bi bi-box-arrow-in-right"></i> Login
</a>
@endguest

@auth
<div class="dropdown">

<button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
Selamat datang, {{ Auth::user()->name }}
</button>

<ul class="dropdown-menu dropdown-menu-end">
<li>
<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="dropdown-item">
<i class="bi bi-box-arrow-right"></i> Logout
</button>
</form>
</li>
</ul>

</div>
@endauth

</div>

</div>
</div>
</nav>

<main>
@yield('content')
</main>

<footer class="py-3">
© 2025 - Nalla Prayadita. Seluruh hak cipta dilindungi.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>