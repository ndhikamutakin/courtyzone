@extends('layouts.user')

@section('content')

<h2>Edit Lapangan</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.courts.update', $court) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Lapangan</label>
        <input type="text"
               name="nama_lapangan"
               class="form-control"
               value="{{ old('nama_lapangan', $court->nama_lapangan) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Jenis Lapangan</label>

        <select name="jenis" class="form-control" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Karpet" {{ old('jenis', $court->jenis) == 'Karpet' ? 'selected' : '' }}>Karpet</option>
            <option value="Vinyl" {{ old('jenis', $court->jenis) == 'Vinyl' ? 'selected' : '' }}>Vinyl</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Harga per Jam</label>

        <input type="number"
               name="harga_per_jam"
               class="form-control"
               value="{{ old('harga_per_jam', $court->harga_per_jam) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Status</label>

        <select name="status" class="form-control">
            <option value="tersedia" {{ old('status', $court->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="maintenance" {{ old('status', $court->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">
        Update
    </button>

    <a href="{{ route('admin.courts.index') }}"
       class="btn btn-secondary">
       Kembali
    </a>

</form>

@endsection