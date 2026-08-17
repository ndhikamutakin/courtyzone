@extends('layouts.app')

@section('content')

<h2>Tambah Lapangan</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.courts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Lapangan</label>
        <input type="text"
               name="nama_lapangan"
               class="form-control"
               value="{{ old('nama_lapangan') }}"
               required>
    </div>

    <div class="mb-3">
        <label>Jenis Lapangan</label>

        <select name="jenis" class="form-control" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Karpet" {{ old('jenis') == 'Karpet' ? 'selected' : '' }}>Karpet</option>
            <option value="Vinyl" {{ old('jenis') == 'Vinyl' ? 'selected' : '' }}>Vinyl</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Harga per Jam</label>

        <input type="number"
               name="harga_per_jam"
               class="form-control"
               value="{{ old('harga_per_jam') }}"
               required>
    </div>

    <div class="mb-3">
        <label>Status</label>

        <select name="status" class="form-control">
            <option value="tersedia">Tersedia</option>
            <option value="maintenance">Maintenance</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('admin.courts.index') }}"
       class="btn btn-secondary">
       Kembali
    </a>

</form>

@endsection