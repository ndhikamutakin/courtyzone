@extends('layouts.app')

@section('content')

<style>

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.page-header h2{
    font-weight:700;
    margin-bottom:5px;
}

.page-header p{
    color:#6b7280;
    margin:0;
}

.stat-card{
    background:white;
    border:none;
    border-radius:20px;
    padding:22px;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.icon-box{
    width:65px;
    height:65px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.bg-blue{
    background:#e0edff;
    color:#2563eb;
}

.bg-green{
    background:#dcfce7;
    color:#16a34a;
}

.bg-orange{
    background:#fef3c7;
    color:#d97706;
}

.bg-purple{
    background:#ede9fe;
    color:#7c3aed;
}

.table-card{
    background:white;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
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
}

.badge-success{
    background:#dcfce7;
    color:#16a34a;
}

.badge-warning{
    background:#fef3c7;
    color:#d97706;
}

.badge-danger{
    background:#fee2e2;
    color:#dc2626;
}

.action-btn{
    border-radius:10px;
}

</style>

<div class="page-header">

    <div>
        <h2>Kelola Reservasi</h2>
        <p>Kelola seluruh data reservasi lapangan.</p>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold">{{ $reservations->count() }}</h3>
                <div class="text-muted">Total Reservasi</div>
            </div>

            <div class="icon-box bg-blue">
                <i class="bi bi-calendar-event"></i>
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold">
                    {{ $reservations->where('status','disetujui')->count() }}
                </h3>
                <div class="text-muted">Disetujui</div>
            </div>

            <div class="icon-box bg-green">
                <i class="bi bi-check-circle"></i>
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold">
                    {{ $reservations->where('status','pending')->count() }}
                </h3>
                <div class="text-muted">Menunggu</div>
            </div>

            <div class="icon-box bg-orange">
                <i class="bi bi-clock"></i>
            </div>

        </div>
    </div>

</div>

<div class="table-card">

<div class="card-header">
    <h5 class="mb-0">
        <i class="bi bi-list-ul me-2"></i>
        Daftar Reservasi
    </h5>
</div>

<div class="card-body">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($reservations as $reservation)

                <tr>

                    <td>
                        <strong>#{{ $reservation->id }}</strong>
                    </td>

                    <td>
                        {{ $reservation->user->name ?? '-' }}
                    </td>

                    <td>
                        {{ $reservation->court->nama_lapangan ?? '-' }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($reservation->tanggal)->format('d M Y') }}
                    </td>

                    <td>
                        {{ $reservation->jam_mulai }}
                        -
                        {{ $reservation->jam_selesai }}
                    </td>

                    <td>

                        @if($reservation->payment_status == 'lunas')

                            <span class="badge bg-success">
                                Lunas
                            </span>

                        @elseif($reservation->payment_status == 'menunggu_verifikasi')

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

                        @if($reservation->status == 'pending')

                            <span class="badge-status badge-warning">
                                Pending
                            </span>

                        @elseif($reservation->status == 'disetujui')

                            <span class="badge-status badge-success">
                                Disetujui
                            </span>

                        @else

                            <span class="badge-status badge-danger">
                                Ditolak
                            </span>

                        @endif

                    </td>

                    <td class="text-end">

                        @if($reservation->payment_status == 'menunggu_verifikasi')

                            <form action="{{ route('admin.reservations.payment-approve',$reservation->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf

                                <button type="submit"
                                        class="btn btn-success btn-sm">

                                    <i class="bi bi-check-lg"></i>

                                </button>

                            </form>

                            <form action="{{ route('admin.reservations.payment-reject',$reservation->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf

                                <button type="submit"
                                        class="btn btn-danger btn-sm">

                                    <i class="bi bi-x-lg"></i>

                                </button>

                            </form>

                        @else

                            <span class="text-muted">
                                Selesai
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8"
                        class="text-center text-muted py-4">

                        Belum ada data reservasi

                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>


</div>

@endsection