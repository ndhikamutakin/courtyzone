@extends('layouts.app')

@section('content')


<style>
.dashboard-bg{
    min-height:100vh;
    background:transparent;
}
/* HERO */

.hero-banner{
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    border-radius:28px;
    padding:40px;
    color:white;
    position:relative;
    overflow:hidden;
    margin-bottom:30px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.hero-banner::before{
    content:'';
    position:absolute;
    width:350px;
    height:350px;
    right:-120px;
    top:-100px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.hero-banner::after{
    content:'';
    position:absolute;
    right:60px;
    top:50%;
    transform:translateY(-50%);
    font-size:120px;
    opacity:.15;
}

.hero-title{
    font-size:42px;
    font-weight:800;
    margin-bottom:10px;
}

.hero-subtitle{
    font-size:18px;
    opacity:.9;
}

/* STAT CARD */

.stat-card{
    border:none;
    border-radius:24px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-6px);
}

.stat-icon{
    width:72px;
    height:72px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:28px;
}

.green{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.purple{
    background:linear-gradient(135deg,#8b5cf6,#7c3aed);
}

.orange{
    background:linear-gradient(135deg,#f59e0b,#ea580c);
}

/* QUICK MENU */

.menu-card{
    background:white;
    border:none;
    border-radius:24px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
    transition:.3s;
    text-decoration:none;
    color:#111827;
    display:block;
}

.menu-card:hover{
    transform:translateY(-5px);
    color:#111827;
}

.menu-card i{
    font-size:28px;
}

.table-card{
    border:none;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

</style>

<div class="container py-4">

    <div class="hero-banner">

        <h1 class="hero-title">
            Selamat Datang, Admin CourtyZone
        </h1>

        <p class="hero-subtitle">
            Kelola seluruh aktivitas CourtyZone dari dashboard admin.
        </p>

    </div>

    {{-- STATISTIK --}}

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Total Lapangan</small>
                        <h2 class="fw-bold mt-2">{{ $totalCourts }}</h2>
                    </div>

                    <div class="stat-icon green">
                        <i class="bi bi-bounding-box"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Total Reservasi</small>
                        <h2 class="fw-bold mt-2">{{ $totalReservations }}</h2>
                    </div>

                    <div class="stat-icon blue">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Total Raket</small>
                        <h2 class="fw-bold mt-2">{{ $totalRackets }}</h2>
                    </div>

                    <div class="stat-icon purple">
                        <i class="bi bi-dribbble"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Rental Raket</small>
                        <h2 class="fw-bold mt-2">{{ $totalRentals }}</h2>
                    </div>

                    <div class="stat-icon orange">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- MENU CEPAT --}}

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.courts.index') }}" class="menu-card">

                <i class="bi bi-bounding-box text-success"></i>

                <h5 class="mt-3 fw-bold">
                    Kelola Lapangan
                </h5>

                <p class="text-muted mb-0">
                    Tambah, edit dan hapus lapangan.
                </p>

            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.reservations.index') }}" class="menu-card">

                <i class="bi bi-calendar-event text-primary"></i>

                <h5 class="mt-3 fw-bold">
                    Kelola Reservasi
                </h5>

                <p class="text-muted mb-0">
                    Approve dan kelola reservasi.
                </p>

            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.rackets.index') }}" class="menu-card">

                <i class="bi bi-dribbble text-purple"></i>

                <h5 class="mt-3 fw-bold">
                    Kelola Raket
                </h5>

                <p class="text-muted mb-0">
                    Kelola stok dan harga raket.
                </p>

            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.racket-rentals.index') }}" class="menu-card">

                <i class="bi bi-arrow-repeat text-warning"></i>

                <h5 class="mt-3 fw-bold">
                    Rental Raket
                </h5>

                <p class="text-muted mb-0">
                    Kelola penyewaan raket.
                </p>

            </a>
        </div>

    </div>

    {{-- TABEL --}}

    <div class="row g-4">

        <div class="col-lg-6">

            <div class="card table-card">

                <div class="card-header bg-white">
                    <h5 class="mb-0">Reservasi Terbaru</h5>
                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($latestReservations as $reservation)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $reservation->created_at->format('d M Y') }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="2" class="text-center">
                                    Belum ada data
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card table-card">

                <div class="card-header bg-white">
                    <h5 class="mb-0">Rental Raket Terbaru</h5>
                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($latestRentals as $rental)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $rental->created_at->format('d M Y') }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="2" class="text-center">
                                    Belum ada data
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection