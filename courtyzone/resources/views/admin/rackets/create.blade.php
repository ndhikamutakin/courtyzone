@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Tambah Raket</h2>
        <p>Input data raket baru</p>
    </div>
</div>

<div class="table-card">

    <div class="card-header">
        <h5 class="mb-0">Form Tambah Raket</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.rackets.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.rackets.index') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>

</div>

@endsection