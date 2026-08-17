@extends('layouts.user')

@section('content')

<style>
    .dash-header{
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.1);
    border-radius:20px;
    padding:25px;
    color:white;
    margin-bottom:25px;
}

    .hero-banner{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    padding:35px;
    border-radius:20px;
    margin-bottom:25px;
    position:relative;
    overflow:hidden;
}

.hero-banner::after{
    content:'';
    position:absolute;
    right:-40px;
    top:-40px;
    width:180px;
    height:180px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
}

.hero-banner h3{
    font-weight:700;
    margin-bottom:10px;
}

.hero-banner p{
    color:#cbd5e1;
    margin-bottom:0;
}

    .dash-header h2 {
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .dash-header p {
        color: #9ca3af;
        margin: 0;
    }

    .menu-card{
    background:rgba(255,255,255,.95);
    border:none;
    border-radius:18px;
    padding:1.5rem;
    height:100%;
    text-decoration:none;
    color:#1f2937;
    display:flex;
    flex-direction:column;
    gap:.6rem;
    transition:.3s;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

    .menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.08);
        color: #1f2937;
    }

    .menu-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #fff;
    }

    .icon-primary {
        background: linear-gradient(135deg,#4ade80,#16a34a);
    }

    .icon-success {
        background: linear-gradient(135deg,#38bdf8,#0284c7);
    }

    .icon-secondary {
        background: linear-gradient(135deg,#a78bfa,#7c3aed);
    }

    .icon-warning {
        background: linear-gradient(135deg,#fbbf24,#f59e0b);
    }

    .icon-danger {
        background: linear-gradient(135deg,#fb7185,#e11d48);
    }

    .menu-card h5 {
        font-weight: 700;
        margin: 0;
    }

    .menu-card p {
        color: #6b7280;
        font-size: 0.9rem;
        margin: 0;
    }

    .btn-logout-soft {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        padding: 0.55rem 1.4rem;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-logout-soft:hover {
        background: #fecaca;
    }
</style>

<div class="hero-banner">
    <h3>
        Selamat Datang di CourtyZone
    </h3>

    <p>
        Reservasi lapangan dan sewa raket kini lebih mudah.
        Kelola seluruh aktivitas bermain padel Anda dalam satu platform.
    </p>
</div>

<div class="dash-header">
    <h2>Halo, {{ Auth::user()->name }}</h2>
    <p>
        Pilih menu yang ingin kamu gunakan.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reservations.create') }}" class="menu-card">
            <div class="menu-icon icon-primary">
                <i class="bi bi-calendar-plus-fill"></i>
            </div>
            <h5>Reservasi Lapangan</h5>
            <p>Booking lapangan padel favoritmu.</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('courts.index') }}" class="menu-card">
            <div class="menu-icon icon-success">
                <i class="bi bi-grid-3x3-gap-fill"></i>
            </div>
            <h5>Lihat Lapangan</h5>
            <p>Lihat daftar lapangan yang tersedia.</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('rackets.index') }}" class="menu-card">
            <div class="menu-icon icon-warning">
                <i class="bi bi-dribbble"></i>
            </div>
            <h5>Sewa Raket</h5>
            <p>Sewa raket padel sesuai kebutuhan.</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('reservations.history') }}" class="menu-card">
            <div class="menu-icon icon-secondary">
                <i class="bi bi-clock-history"></i>
            </div>
            <h5>Riwayat Reservasi</h5>
            <p>Lihat status dan histori booking.</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('racket-rentals.history') }}" class="menu-card">
            <div class="menu-icon icon-danger">
                <i class="bi bi-receipt"></i>
            </div>
            <h5>Riwayat Rental</h5>
            <p>Lihat status penyewaan raket.</p>
        </a>
    </div>

</div>



@endsection