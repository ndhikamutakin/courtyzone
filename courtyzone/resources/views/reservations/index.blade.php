@extends('layouts.user')

@section('content')

<h2 class="mb-4">Kelola Reservasi</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($reservations->isEmpty())
    <div class="alert alert-info">Belum ada reservasi masuk.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>User</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Total</th>
                    <th>Bukti Bayar</th>
                    <th>Status Pembayaran</th>
                    <th>Status Reservasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reservations as $r)
                    <tr>
                        <td>{{ $r->user->name ?? '-' }}</td>
                        <td>{{ $r->court->nama_lapangan ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $r->jam_mulai }} - {{ $r->jam_selesai }}</td>
                        <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($r->payment_proof)
                                <a href="{{ asset('storage/' . $r->payment_proof) }}" target="_blank">
                                    Lihat Bukti
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($r->payment_status === 'menunggu_verifikasi')
                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                            @elseif ($r->payment_status === 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if ($r->status === 'pending')
                                <span class="badge bg-secondary">Pending</span>
                            @elseif ($r->status === 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($r->payment_status === 'menunggu_verifikasi' && $r->status === 'pending')
                                {{-- Tahap 1: verifikasi pembayaran dulu --}}
                                <form action="{{ route('admin.reservations.payment-approve', $r->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Setujui Pembayaran
                                    </button>
                                </form>
                                <form action="{{ route('admin.reservations.payment-reject', $r->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Tolak pembayaran ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Tolak Pembayaran
                                    </button>
                                </form>
                            @elseif ($r->payment_status === 'lunas' && $r->status === 'pending')
                                {{-- Tahap 2: pembayaran sudah lunas, tinggal approve reservasi --}}
                                <form action="{{ route('admin.reservations.approve', $r->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        Setujui Reservasi
                                    </button>
                                </form>
                                <form action="{{ route('admin.reservations.reject', $r->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Tolak reservasi ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Tolak Reservasi
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">Selesai diproses</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection