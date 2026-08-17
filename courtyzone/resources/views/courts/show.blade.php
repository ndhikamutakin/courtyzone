@extends('layouts.user')

@section('content')

<style>

.page-title{
    color:white;
    font-weight:700;
    margin-bottom:25px;
}

.detail-card{
    background:white;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.detail-header{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    padding:30px;
}

.icon-box{
    width:70px;
    height:70px;
    border-radius:18px;
    background:rgba(255,255,255,.15);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
}

.detail-body{
    padding:30px;
}

.info-item{
    padding:15px 0;
    border-bottom:1px solid #e5e7eb;
}

.info-item:last-child{
    border-bottom:none;
}

.price{
    font-size:28px;
    font-weight:700;
    color:#16a34a;
}

.btn-book{
    background:#22c55e;
    border:none;
    border-radius:12px;
    padding:12px 24px;
    font-weight:600;
}

.btn-book:hover{
    background:#16a34a;
}

.btn-back{
    border-radius:12px;
}

</style>

<h2 class="page-title">
    Detail Lapangan
</h2>

<a href="{{ route('courts.index') }}"
   class="btn btn-light btn-back mb-4">

    <i class="bi bi-arrow-left me-2"></i>
    Kembali ke Daftar Lapangan

</a>

<div class="detail-card">

    <div class="detail-header">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h3 class="fw-bold mb-2">
                    {{ $court->nama_lapangan }}
                </h3>

                <p class="mb-0 opacity-75">
                    Lapangan Padel CourtyZone
                </p>

            </div>

            <div class="icon-box">
                <i class="bi bi-grid-3x3-gap-fill"></i>
            </div>

        </div>

    </div>

    <div class="detail-body">

        <div class="info-item">

            <div class="text-muted mb-1">
                Jenis Lapangan
            </div>

            <strong>
                {{ $court->jenis }}
            </strong>

        </div>

        <div class="info-item">

            <div class="text-muted mb-1">
                Harga Sewa
            </div>

            <div class="price">
                Rp {{ number_format($court->harga_per_jam,0,',','.') }}
            </div>

            <small class="text-muted">
                per jam
            </small>

        </div>

        <div class="mt-4">

            <a href="{{ route('reservations.create') }}?court_id={{ $court->id }}"
               class="btn btn-book">

                <i class="bi bi-calendar-check me-2"></i>

                Booking Lapangan Ini

            </a>

        </div>

    </div>

</div>

@endsection