<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://g.top4top.io/p_3776z3u0u1.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #151515, #0c0c0c);
        }

        .sidebar a {
            color: white;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .logo {
            width: 35px;
            margin-right: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            font-weight: bold;
            font-size: 16px;
        }

        .text-project {
            color: #00c3ff;
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar text-white p-3">

        <!-- LOGO + NAMA -->
        <div class="brand mb-3">
            <img src="https://g.top4top.io/p_3776z3u0u1.png" class="logo">
            <span>
                <span class="text-project">Project</span> Toko Online
            </span>
        </div>

        <hr>

        <!-- ✅ MENU SUDAH DIPERBAIKI -->
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="/backend/beranda" class="nav-link">Beranda</a>
            </li>
            <li class="nav-item">
                <a href="/backend/user" class="nav-link">User</a>
            </li>
            <li class="nav-item">
                <a href="/backend/produk" class="nav-link">Data Produk</a>
            </li>
        </ul>

    </div>

    <!-- Content -->
    <div class="p-4 w-100">
        @yield('content')
    </div>

</div>

</body>
</html>