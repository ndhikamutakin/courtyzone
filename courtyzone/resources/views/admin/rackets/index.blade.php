@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Kelola Raket</h2>
        <p>Kelola data raket yang tersedia untuk rental.</p>
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold">{{ $rackets->count() }}</h3>
                <div class="text-muted">Total Raket</div>
            </div>
            <div class="icon-box bg-blue">
                <i class="bi bi-basket"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold">{{ $rackets->where('status','tersedia')->count() }}</h3>
                <div class="text-muted">Tersedia</div>
            </div>
            <div class="icon-box bg-green">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold">{{ $rackets->where('status','disewa')->count() }}</h3>
                <div class="text-muted">Disewa</div>
            </div>
            <div class="icon-box bg-orange">
                <i class="bi bi-clock"></i>
            </div>
        </div>
    </div>

</div>

<div class="table-card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Daftar Raket
        </h5>

        <a href="{{ route('admin.rackets.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah
        </a>

    </div>

    <div class="card-body">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($rackets as $racket)

                <tr>
                    <td>#{{ $racket->id }}</td>
                    <td>{{ $racket->name }}</td>
                    <td>{{ $racket->stock }}</td>
                    <td>Rp {{ number_format($racket->price,0,',','.') }}</td>

                    <td class="text-end">

                        <a href="{{ route('admin.rackets.edit',$racket->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.rackets.destroy',$racket->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Hapus?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Tidak ada data
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection