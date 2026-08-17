@extends('layouts.user')

@section('content')

<style>

.page-title{
    color:white;
    font-weight:700;
    margin-bottom:25px;
}

.court-card{
    background:white;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    transition:.3s;
    height:100%;
}

.court-card:hover{
    transform:translateY(-6px);
}

.court-header{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    padding:20px;
}

.court-icon{
    width:60px;
    height:60px;
    border-radius:15px;
    background:rgba(255,255,255,.15);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.court-body{
    padding:20px;
}

.price{
    font-size:22px;
    font-weight:700;
    color:#16a34a;
}

.btn-book{
    background:#22c55e;
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:600;
}

.btn-book:hover{
    background:#16a34a;
}

.empty-card{
    background:white;
    border-radius:20px;
    padding:40px;
    text-align:center;
}

</style>

<h2 class="page-title">
    Daftar Lapangan
</h2>

@if($courts->isEmpty())

<div class="empty-card">

    <i class="bi bi-calendar-x fs-1 text-secondary"></i>

    <h4 class="mt-3">
        Belum Ada Lapangan
    </h4>

    <p class="text-muted mb-0">
        Saat ini belum ada lapangan yang tersedia.
    </p>

</div>

@else

<div class="row g-4">

@foreach($courts as $court)

<div class="col-md-6 col-lg-4">

    <div class="court-card">

        <div class="court-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1 fw-bold">
                        {{ $court->nama_lapangan }}
                    </h5>

                    <small>
                        {{ $court->jenis }}
                    </small>

                </div>

                <div class="court-icon">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </div>

            </div>

        </div>

        <div class="court-body">

            <div class="mb-3">

                <div class="text-muted">
                    Harga Sewa
                </div>

                <div class="price">
                    Rp {{ number_format($court->harga_per_jam,0,',','.') }}
                </div>

                <small class="text-muted">
                    per jam
                </small>

            </div>

            <a href="{{ route('courts.show',$court) }}"
               class="btn btn-book w-100">

                <i class="bi bi-calendar-check me-2"></i>

                Lihat Detail & Booking

            </a>

        </div>

    </div>

</div>

@endforeach

</div>

@endif

@endsection