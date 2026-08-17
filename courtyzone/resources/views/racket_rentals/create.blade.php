@extends('layouts.user')

@section('content')

<style>

.page-title{
    color:white;
    font-weight:700;
    margin-bottom:25px;
}

.form-card{
    background:white;
    border:none;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.info-box{
    background:#f8fafc;
    border-radius:15px;
    padding:20px;
    margin-bottom:25px;
}

.form-label{
    font-weight:600;
    color:#374151;
}

.form-control,
.form-select{
    min-height:50px;
    border-radius:12px;
}

.btn-rent{
    background:#22c55e;
    border:none;
    border-radius:12px;
    padding:12px 24px;
    font-weight:600;
}

.btn-rent:hover{
    background:#16a34a;
}

</style>

<h2 class="page-title">
    Sewa Raket
</h2>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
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

<div class="form-card">

    <div class="info-box">

        <h4 class="fw-bold mb-3">
            {{ $racket->name }}
        </h4>

        <p class="mb-2">
            Harga per jam:
            <strong class="text-success">
                Rp {{ number_format($racket->price,0,',','.') }}
            </strong>
        </p>

        <p class="mb-0">
            Stok tersedia:
            <strong>
                {{ $racket->stock }}
            </strong>
        </p>

    </div>

    <form action="{{ route('rackets.store') }}" method="POST">

        @csrf

        <input type="hidden"
               name="racket_id"
               value="{{ $racket->id }}">

        <div class="mb-3">

            <label class="form-label">
                Jumlah Raket
            </label>

            <input type="number"
                   name="jumlah"
                   min="1"
                   max="{{ $racket->stock }}"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Tanggal Main
            </label>

            <input type="date"
                   name="tanggal_sewa"
                   class="form-control"
                   required>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Durasi Sewa (Jam)
            </label>

            <select name="durasi"
                    class="form-select"
                    required>

                <option value="">
                    Pilih Durasi
                </option>

                <option value="1">1 Jam</option>
                <option value="2">2 Jam</option>
                <option value="3">3 Jam</option>
                <option value="4">4 Jam</option>
                <option value="5">5 Jam</option>
                <option value="6">6 Jam</option>

            </select>

        </div>

        <button type="submit"
                class="btn btn-rent">

            Sewa Sekarang

        </button>

        <a href="{{ route('rackets.index') }}"
           class="btn btn-secondary ms-2">

            Kembali

        </a>

    </form>

</div>

@endsection