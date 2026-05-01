<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>
@page {
    size: A4 landscape;
    margin: 0;
}

body {
    margin: 0;
    padding: 0;
    font-family: sans-serif;
}

/* Container */
.page {
    position: relative;
    width: 100%;
    height: 100%;
}

/* Background */
.bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

/* Nama */
.nama {
    position: absolute;
    top: 54%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 42px;
    font-weight: bold;
    text-align: center;
    width: 80%;
}

/* Deskripsi */
.deskripsi {
    position: absolute;
    top: 60%;
    left: 50%;
    transform: translateX(-50%);
    font-size: 18px;
    text-align: center;
    width: 70%;
    line-height: 1.5;
}

/* Nilai */
.nilai {
    position: absolute;
    top: 69%;
    left: 50%;
    transform: translateX(-50%);
    font-size: 20px;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="page">

    <img src="{{ public_path('assets/img/sertifikat.png') }}" class="bg">

    <div class="nama">
        {{ $nama }}
    </div>

    <div class="deskripsi">
        {{ $deskripsi }}
    </div>

    <div class="nilai">
        Nilai: {{ $nilai ?? '-' }}
    </div>

</div>

</body>
</html>