<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Honda Bintang Motor')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <style>
        :root{--honda-red:#cc0c16}.text-honda{color:var(--honda-red)!important}.bg-honda{background:var(--honda-red)!important}.btn-honda{background:var(--honda-red);border-color:var(--honda-red);color:#fff}.btn-honda:hover{background:#a80912;color:#fff}
        .sidebar{width:248px;min-height:100vh;background:#fff;border-right:1px solid #eee}.sidebar a{color:#45474a;text-decoration:none;padding:.75rem 1rem;border-radius:.5rem}.sidebar a:hover,.sidebar a.active{background:#fdebec;color:var(--honda-red)}.content{min-width:0}.card-stat{border:0;border-radius:14px;box-shadow:0 4px 18px rgba(0,0,0,.06)}.table-wrap{overflow-x:auto}
        @media(max-width:991px){.sidebar{display:none!important}.mobile-nav{display:flex!important}}.mobile-nav{display:none}
    </style>
</head>
<body class="bg-light">
<nav class="navbar border-bottom sticky-top bg-white">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-honda" href="/">HONDA BINTANG MOTOR</a>
        <div class="d-flex align-items-center gap-2">
            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            <form method="POST" action="/logout">@csrf<button class="btn btn-outline-danger btn-sm">Keluar</button></form>
        </div>
    </div>
</nav>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column">
        <div class="d-grid gap-1">
            @if(auth()->user()->isAdmin())
                <a href="/admin/dashboard">Dashboard</a>
                <a href="/admin/customers">Pelanggan</a>
                <a href="/admin/mechanics">Mekanik</a>
                <a href="/admin/motorcycles">Data Motor</a>
                <a href="/admin/services">Layanan</a>
                <a href="/admin/bookings">Booking</a>
                <a href="/admin/transactions">Transaksi</a>
                <a href="/admin/reports">Laporan</a>
            @else
                <a href="/pelanggan/dashboard">Dashboard</a>
                <a href="/pelanggan/profile">Profil</a>
                <a href="/pelanggan/motorcycles">Motor Saya</a>
                <a href="/pelanggan/services">Layanan</a>
                <a href="/pelanggan/bookings/create">Booking Baru</a>
                <a href="/pelanggan/bookings">Booking Saya</a>
                <a href="/pelanggan/history">Riwayat Service</a>
            @endif
        </div>
    </aside>
    <main class="content p-3 p-lg-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
<nav class="mobile-nav navbar fixed-bottom border-top justify-content-around">
    @if(auth()->user()->isAdmin())
        <a href="/admin/dashboard" class="text-honda">Dashboard</a>
        <a href="/admin/bookings" class="text-honda">Booking</a>
        <a href="/admin/reports" class="text-honda">Laporan</a>
    @else
        <a href="/pelanggan/dashboard" class="text-honda">Dashboard</a>
        <a href="/pelanggan/bookings/create" class="text-honda">Booking</a>
        <a href="/pelanggan/bookings" class="text-honda">Riwayat</a>
    @endif
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
