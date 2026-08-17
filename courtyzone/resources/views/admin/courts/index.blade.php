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

.stats-card{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
    height:100%;
}

.stats-icon{
    width:65px;
    height:65px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
}

.green{
    background:#dcfce7;
    color:#16a34a;
}

.blue{
    background:#dbeafe;
    color:#2563eb;
}

.orange{
    background:#fef3c7;
    color:#d97706;
}

.purple{
    background:#f3e8ff;
    color:#9333ea;
}

.table-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
}

.table thead{
    background:#f8fafc;
}

.badge-status{
    padding:8px 14px;
    border-radius:30px;
    font-size:13px;
}

.btn-edit{
    border-radius:10px;
}

.btn-delete{
    border-radius:10px;
}

</style>

<div class="page-header">


<div>
    <h2>Kelola Lapangan</h2>
    <p>Kelola semua data lapangan yang tersedia.</p>
</div>

<a href="{{ route('admin.courts.create') }}"
   class="btn btn-success px-4 py-2">
    <i class="bi bi-plus-lg"></i>
    Tambah Lapangan
</a>


</div>

<div class="row g-4 mb-4">

<div class="col-md-3">
    <div class="stats-card">

        <div class="d-flex align-items-center gap-3">

            <div class="stats-icon green">
                <i class="bi bi-bounding-box"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-0">
                    {{ $courts->count() }}
                </h3>

                <small class="text-muted">
                    Total Lapangan
                </small>
            </div>

        </div>

    </div>
</div>

<div class="col-md-3">
    <div class="stats-card">

        <div class="d-flex align-items-center gap-3">

            <div class="stats-icon blue">
                <i class="bi bi-check-circle"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-0">
                    {{ $courts->where('status','tersedia')->count() }}
                </h3>

                <small class="text-muted">
                    Tersedia
                </small>
            </div>

        </div>

    </div>
</div>

<div class="col-md-3">
    <div class="stats-card">

        <div class="d-flex align-items-center gap-3">

            <div class="stats-icon orange">
                <i class="bi bi-tools"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-0">
                    {{ $courts->where('status','maintenance')->count() }}
                </h3>

                <small class="text-muted">
                    Maintenance
                </small>
            </div>

        </div>

    </div>
</div>

<div class="col-md-3">
    <div class="stats-card">

        <div class="d-flex align-items-center gap-3">

            <div class="stats-icon purple">
                <i class="bi bi-x-circle"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-0">0</h3>

                <small class="text-muted">
                    Tidak Tersedia
                </small>
            </div>

        </div>

    </div>
</div>


</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-card">


<div class="p-4 border-bottom">
    <h5 class="mb-0">
        <i class="bi bi-list-ul"></i>
        Daftar Lapangan
    </h5>
</div>

<div class="table-responsive">

    <table class="table align-middle mb-0">

        <thead>

            <tr>
                <th>#</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Harga / Jam</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>

        </thead>

        <tbody>

            @forelse($courts as $court)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    <strong>
                        {{ $court->nama_lapangan }}
                    </strong>
                </td>

                <td>{{ $court->jenis }}</td>

                <td>
                    Rp {{ number_format($court->harga_per_jam,0,',','.') }}
                </td>

                <td>

                    @if($court->status == 'tersedia')

                        <span class="badge bg-success badge-status">
                            Tersedia
                        </span>

                    @else

                        <span class="badge bg-warning text-dark badge-status">
                            Maintenance
                        </span>

                    @endif

                </td>

                <td class="text-center">

                    <a href="{{ route('admin.courts.edit',$court) }}"
                       class="btn btn-outline-primary btn-sm btn-edit">

                        <i class="bi bi-pencil"></i>
                        Edit

                    </a>

                    <form action="{{ route('admin.courts.destroy',$court) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin hapus lapangan ini?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-outline-danger btn-sm btn-delete">

                            <i class="bi bi-trash"></i>
                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6"
                    class="text-center py-5 text-muted">

                    Belum ada data lapangan

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>


</div>

@endsection
