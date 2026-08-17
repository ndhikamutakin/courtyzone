@extends('layouts.user')

@section('content')

<style>

.page-title{
    color:white;
    font-weight:700;
    margin-bottom:25px;
}

.racket-card{
    background:white;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    transition:.3s;
}

.racket-card:hover{
    transform:translateY(-5px);
}

.racket-icon{
    width:70px;
    height:70px;
    border-radius:18px;
    background:#dcfce7;
    color:#16a34a;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
}

.stock-badge{
    background:#e0f2fe;
    color:#0284c7;
    padding:6px 12px;
    border-radius:10px;
    font-size:13px;
    font-weight:600;
}

.price{
    color:#16a34a;
    font-size:22px;
    font-weight:700;
}

.btn-rent{
    background:#22c55e;
    border:none;
    border-radius:12px;
    padding:10px;
    font-weight:600;
}

.btn-rent:hover{
    background:#16a34a;
}

</style>

<h2 class="page-title">
    Sewa Raket Padel
</h2>

<div class="row g-4">

@foreach($rackets as $racket)

<div class="col-md-4">

    <div class="racket-card h-100">

        <div class="card-body p-4">

            <div class="racket-icon mb-3">
                <i class="bi bi-dribbble"></i>
            </div>

            <h4 class="fw-bold">
                {{ $racket->name }}
            </h4>

            <div class="stock-badge mt-2 mb-3">
                Stok: {{ $racket->stock }}
            </div>

            <div class="price mb-3">
                Rp {{ number_format($racket->price,0,',','.') }}/jam
            </div>

            <a href="{{ route('rackets.rent',$racket->id) }}"
               class="btn btn-rent w-100">

                Sewa Sekarang

            </a>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection