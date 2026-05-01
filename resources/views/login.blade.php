<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Auth | Data Learning Academy</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#eaf2fb;
}

/* CONTAINER */
.container{
    width:850px;
    height:520px;
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    position:relative;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

/* FORM */
.form-container{
    position:absolute;
    top:0;
    height:100%;
    width:50%;
    transition:0.6s ease-in-out;
}

.login-container{
    left:0;
    z-index:2;
}

.register-container{
    left:0;
    opacity:0;
    z-index:1;
}

.container.active .login-container{
    transform:translateX(100%);
}

.container.active .register-container{
    transform:translateX(100%);
    opacity:1;
    z-index:5;
}

form{
    background:#fff;
    display:flex;
    flex-direction:column;
    padding:40px;
    height:100%;
    justify-content:center;
}

/* LOGO */
.logo{
    text-align:center;
    margin-bottom:10px;
}

.logo img{
    width:90px;
    filter:drop-shadow(0 4px 6px rgba(0,0,0,0.2));
}

h2{
    text-align:center;
    color:#0f2f4d;
}

.subtitle{
    text-align:center;
    font-size:13px;
    color:#6c757d;
    margin-bottom:15px;
}

/* ALERT */
.alert{
    padding:10px;
    border-radius:6px;
    margin-bottom:10px;
    font-size:13px;
    text-align:center;
}

.alert-error{
    background:#ffe5e5;
    color:#b30000;
}

.alert-success{
    background:#e6ffed;
    color:#1a7f37;
}

/* INPUT */
input{
    margin:8px 0;
    padding:10px;
    border:1px solid #d0dce9;
    border-radius:6px;
}

/* BUTTON */
button{
    margin-top:10px;
    padding:10px;
    border:none;
    background:#0f2f4d;
    color:white;
    border-radius:25px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#0b243a;
}

/* OVERLAY */
.overlay-container{
    position:absolute;
    top:0;
    left:50%;
    width:50%;
    height:100%;
    overflow:hidden;
    transition:transform 0.6s ease-in-out;
    z-index:100;
}

.container.active .overlay-container{
    transform:translateX(-100%);
}

.overlay{
    background:#0f2f4d;
    color:#fff;
    position:relative;
    left:-100%;
    height:100%;
    width:200%;
    display:flex;
    transition:transform 0.6s ease-in-out;
}

.container.active .overlay{
    transform:translateX(50%);
}

.overlay-panel{
    width:50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:40px;
}

.overlay-panel h2{
    color:#fff;
}

.overlay-panel p{
    font-size:14px;
    margin:10px 0 20px;
}

.overlay-panel button{
    background:transparent;
    border:2px solid white;
    padding:10px 35px;
    border-radius:30px;
    font-size:14px;
}

.overlay-panel button:hover{
    background:#fff;
    color:#0f2f4d;
}
</style>
</head>

<body>

<div class="container" id="container">

    <!-- LOGIN -->
    <div class="form-container login-container">
        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="logo">
                <img src="{{ asset('assets/img/logo-bapperida.png') }}">
            </div>

            <h2>Login</h2>
            <p class="subtitle">Data Learning Academy</p>

            <!-- NOTIFIKASI -->
            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>
    </div>

    <!-- REGISTER -->
    <div class="form-container register-container">
        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="logo">
                <img src="{{ asset('assets/img/logo-bapperida.png') }}">
            </div>

            <h2>Pendaftaran Akun</h2>
            <p class="subtitle">Data Learning Academy</p>

            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Daftar</button>
        </form>
    </div>

    <!-- OVERLAY -->
    <div class="overlay-container">
        <div class="overlay">

            <div class="overlay-panel">
                <h2>Selamat Datang Kembali</h2>
                <p>Silakan masuk menggunakan akun yang telah terdaftar</p>
                <button id="login">Login</button>
            </div>

            <div class="overlay-panel">
                <h2>Data Learning Academy</h2>
                <p>Platform pembelajaran literasi data untuk mendukung pengambilan keputusan berbasis data</p>
                <button id="register">Register</button>
            </div>

        </div>
    </div>

</div>

<script>

const container = document.getElementById('container');

document.getElementById('register').onclick = () => {
    container.classList.add("active");
};

document.getElementById('login').onclick = () => {
    container.classList.remove("active");
};

</script>

</body>
</html>