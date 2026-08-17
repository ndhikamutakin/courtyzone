@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Raket</h2>
        <p>Update data raket</p>
    </div>
</div>

<div class="table-card">

    <div class="card-header">
        <h5 class="mb-0">Form Edit Raket</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.rackets.update',$racket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control"
                       value="{{ $racket->name }}" required>
            </div>

            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control"
                       value="{{ $racket->stock }}" required>
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control"
                       value="{{ $racket->price }}" required>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.rackets.index') }}" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning">Update</button>
            </div>

        </form>

    </div>

</div>

@endsection