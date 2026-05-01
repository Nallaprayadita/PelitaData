<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #0b2a4a, #123e6b);
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 15px;
        }

        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .sidebar .section {
            font-size: 11px;
            text-transform: uppercase;
            opacity: .7;
            margin: 20px 0 10px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #eaeaea;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }

        .sidebar a.active {
            background: rgba(255,255,255,.18);
            font-weight: 600;
        }

        .sidebar .logout {
            color: #ff6b6b;
            margin-top: 30px;
        }

        .sidebar .logout:hover {
            background: rgba(255,0,0,.15);
            color: #fff;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 25px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand">
        <i class="bi bi-layers"></i>
        ADMIN 
    </div>

    <!-- DASHBOARD -->
    <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <!-- MASTER DATA -->
    <div class="section">Master Data</div>

    <a href="/admin/materi" class="{{ request()->is('admin/materi*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Materi
    </a>


    <!-- PEMBELAJARAN -->
    <div class="section">Pembelajaran</div>

    <a href="/admin/hasil-quiz" class="{{ request()->is('admin/hasil-quiz*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart"></i> Hasil Quiz
    </a>

    <a href="/admin/user" class="{{ request()->is('admin/user*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Peserta
    </a>


    <!-- AKUN -->
    <div class="section">Akun</div>

    <a href="/logout" class="logout">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>

</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>