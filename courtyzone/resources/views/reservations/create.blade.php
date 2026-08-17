@extends('layouts.user')

@section('content')

<style>

.form-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.page-title{
    color:white;
    font-weight:700;
    margin-bottom:25px;
}

.form-label{
    font-weight:600;
    color:#374151;
}

.form-control,
.form-select{
    border-radius:12px;
    min-height:50px;
}

.btn-submit{
    background:#22c55e;
    border:none;
    padding:12px 24px;
    border-radius:12px;
    font-weight:600;
}

.btn-submit:hover{
    background:#16a34a;
}

</style>

<h2 class="page-title">
    Reservasi Lapangan
</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">

<form action="{{ route('reservations.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label class="form-label">Pilih Lapangan</label>

        <select name="court_id"
                class="form-select"
                required>

            <option value="">
                -- Pilih Lapangan --
            </option>

            @foreach ($courts as $court)

                <option value="{{ $court->id }}"
                    {{ old('court_id', request('court_id')) == $court->id ? 'selected' : '' }}>

                    {{ $court->nama_lapangan }}
                    ({{ $court->jenis }})
                    - Rp {{ number_format($court->harga_per_jam,0,',','.') }}/jam

                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal</label>

        <input type="date"
               name="tanggal"
               class="form-control"
               value="{{ old('tanggal') }}"
               min="{{ date('Y-m-d') }}"
               required>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">

            <label class="form-label">
                Jam Mulai
            </label>

            <input type="time"
                   name="jam_mulai"
                   class="form-control"
                   value="{{ old('jam_mulai') }}"
                   required>

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">
                Jam Selesai
            </label>

            <input type="time"
                   name="jam_selesai"
                   class="form-control"
                   value="{{ old('jam_selesai') }}"
                   required>

        </div>

    </div>

    <hr>

    <div class="mb-4">

        <label class="form-label">
            Upload Bukti Pembayaran
        </label>

        <input type="file"
               name="payment_proof"
               class="form-control"
               accept="image/png,image/jpeg,image/jpg"
               required>

        <small class="text-muted">
            Format JPG/PNG maksimal 2MB
        </small>

    </div>

    <button type="submit" class="btn btn-submit">
        Ajukan Reservasi
    </button>

    <a href="{{ route('courts.index') }}"
       class="btn btn-secondary ms-2">
        Batal
    </a>

</form>

</div>

@endsection