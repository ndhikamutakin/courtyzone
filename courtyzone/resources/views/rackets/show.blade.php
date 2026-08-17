@extends('layouts.user')

@section('content')

<a href="{{ route('rackets.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
    &larr; Kembali ke Daftar Raket
</a>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="card-title">{{ $racket->name }}</h3>
        <p class="text-muted">Stok: {{ $racket->stock }}</p>
        <p class="fw-bold text-success fs-5">
            Rp {{ number_format($racket->price, 0, ',', '.') }}
        </p>
    </div>
</div>

@endsection