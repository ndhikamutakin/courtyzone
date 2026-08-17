@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Kelola Rental Raket</h2>
        <p>Kelola seluruh data penyewaan raket.</p>
    </div>
</div>

{{-- STATS (meniru style reservasi) --}}
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold">{{ $rentals->count() }}</h3>
                <div class="text-muted">Total Rental</div>
            </div>

            <div class="icon-box bg-blue">
                <i class="bi bi-basket"></i>
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold">
                    {{ $rentals->where('status','dipinjam')->count() }}
                </h3>
                <div class="text-muted">Sedang Dipinjam</div>
            </div>

            <div class="icon-box bg-orange">
                <i class="bi bi-clock"></i>
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold">
                    {{ $rentals->where('status','selesai')->count() }}
                </h3>
                <div class="text-muted">Selesai</div>
            </div>

            <div class="icon-box bg-green">
                <i class="bi bi-check-circle"></i>
            </div>

        </div>
    </div>

</div>

{{-- TABLE CARD (PAKAI STYLE YANG SAMA PERSIS) --}}
<div class="table-card">

    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Daftar Rental Raket
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Raket</th>
                        <th>Jumlah</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pengembalian</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($rentals as $rental)

                    <tr>

                        <td><strong>#{{ $rental->id }}</strong></td>

                        <td>{{ $rental->user->name ?? '-' }}</td>

                        <td>{{ $rental->racket->name ?? '-' }}</td>

                        <td>{{ $rental->jumlah }}</td>

                        <td>{{ $rental->durasi }} Jam</td>

                        <td class="fw-bold text-success">
                            Rp {{ number_format($rental->subtotal,0,',','.') }}
                        </td>

                        {{-- STATUS --}}
                        <td>

                            @if($rental->status == 'pending')

                                <span class="badge-status badge-warning">Pending</span>

                            @elseif($rental->status == 'dipinjam')

                                <span class="badge-status badge-primary" style="background:#dbeafe;color:#2563eb;">
                                    Dipinjam
                                </span>

                            @else

                                <span class="badge-status badge-success">Selesai</span>

                            @endif

                        </td>

                        {{-- PENGEMBALIAN --}}
                        <td>

                            @if($rental->status_pengembalian == 'belum_kembali')

                                <span class="badge-status badge-danger">Belum Kembali</span>

                            @else

                                <span class="badge-status badge-success">Sudah Kembali</span>

                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="text-end">

                            @if($rental->status == 'pending')

                                <form action="{{ route('admin.racket-rentals.approve',$rental->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>

                            @elseif($rental->status == 'dipinjam')

                                <form action="{{ route('admin.racket-rentals.return',$rental->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onclick="return confirm('Yakin sudah dikembalikan?')">
                                    @csrf
                                    <button class="btn btn-primary btn-sm">
                                        <i class="bi bi-box-arrow-in-left"></i>
                                    </button>
                                </form>

                            @else

                                <span class="text-muted">Selesai</span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data rental raket
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection