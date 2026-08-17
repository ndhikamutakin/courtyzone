@extends('layouts.user')

@section('content')

<style>

.page-title{
    color:white;
    font-weight:700;
    margin-bottom:25px;
}

.table-card{
    background:white;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.table-card .card-header{
    background:white;
    border-bottom:1px solid #e5e7eb;
    padding:20px;
}

.table thead{
    background:#f8fafc;
}

.badge-status{
    padding:8px 14px;
    border-radius:10px;
    font-size:12px;
    font-weight:600;
}

.badge-pending{
    background:#fef3c7;
    color:#d97706;
}

.badge-dipinjam{
    background:#dbeafe;
    color:#2563eb;
}

.badge-selesai{
    background:#dcfce7;
    color:#16a34a;
}

.badge-belum{
    background:#fee2e2;
    color:#dc2626;
}

.badge-kembali{
    background:#dcfce7;
    color:#16a34a;
}

</style>

<h2 class="page-title">
    Riwayat Rental Raket
</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-card">

    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-receipt me-2"></i>
            Daftar Rental Raket
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Raket</th>
                        <th>Jumlah</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pengembalian</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($rentals as $rental)

                    <tr>

                        <td>
                            <strong>{{ $rental->racket->name }}</strong>
                        </td>

                        <td>
                            {{ $rental->jumlah }}
                        </td>

                        <td>
                            {{ $rental->durasi }} Jam
                        </td>

                        <td>
                            <strong class="text-success">
                                Rp {{ number_format($rental->subtotal,0,',','.') }}
                            </strong>
                        </td>

                        <td>

                            @if($rental->status == 'pending')

                                <span class="badge-status badge-pending">
                                    Pending
                                </span>

                            @elseif($rental->status == 'dipinjam')

                                <span class="badge-status badge-dipinjam">
                                    Dipinjam
                                </span>

                            @else

                                <span class="badge-status badge-selesai">
                                    Selesai
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($rental->status_pengembalian == 'belum_kembali')

                                <span class="badge-status badge-belum">
                                    Belum Kembali
                                </span>

                            @else

                                <span class="badge-status badge-kembali">
                                    Sudah Kembali
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada riwayat rental.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection