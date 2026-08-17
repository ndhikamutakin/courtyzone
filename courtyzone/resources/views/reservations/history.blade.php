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
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.table-card .card-header{
    padding:20px;
    border-bottom:1px solid #e5e7eb;
    background:white;
}

.table thead{
    background:#f8fafc;
}

.badge-status{
    padding:8px 14px;
    border-radius:10px;
    font-size:12px;
}

.badge-success-custom{
    background:#dcfce7;
    color:#16a34a;
}

.badge-warning-custom{
    background:#fef3c7;
    color:#d97706;
}

.badge-danger-custom{
    background:#fee2e2;
    color:#dc2626;
}

</style>

<h2 class="page-title">
    Riwayat Reservasi Saya
</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($reservations->isEmpty())

    <div class="alert alert-info">
        Kamu belum memiliki reservasi.
        <a href="{{ route('courts.index') }}">
            Booking lapangan sekarang
        </a>
    </div>

@else

<div class="table-card">

    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-clock-history me-2"></i>
            Daftar Reservasi
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($reservations as $r)

                    <tr>

                        <td>
                            {{ $r->court->nama_lapangan ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                        </td>

                        <td>
                            {{ $r->jam_mulai }} - {{ $r->jam_selesai }}
                        </td>

                        <td>

                            @if($r->status == 'pending')

                                <span class="badge-status badge-warning-custom">
                                    Pending
                                </span>

                            @elseif($r->status == 'disetujui')

                                <span class="badge-status badge-success-custom">
                                    Disetujui
                                </span>

                            @else

                                <span class="badge-status badge-danger-custom">
                                    Ditolak
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($r->payment_status == 'lunas')

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @elseif($r->payment_status == 'menunggu_verifikasi')

                                <span class="badge bg-warning text-dark">
                                    Menunggu Verifikasi
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Ditolak
                                </span>

                            @endif

                        </td>

                        <td>
                            <strong class="text-success">
                                Rp {{ number_format($r->total_harga,0,',','.') }}
                            </strong>
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endif

@endsection