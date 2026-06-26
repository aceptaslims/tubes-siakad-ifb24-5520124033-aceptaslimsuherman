@extends('adminlte::page')

@section('title', 'Data KRS Mahasiswa')

@section('css')
<style>
    :root {
        --bg-deep: #020617;
        --accent-blue: #38bdf8;
    }

    .content-wrapper {
        background: radial-gradient(circle at top right, #1e1b4b, var(--bg-deep)) !important;
        color: #f8fafc;
    }

    /* Panel Kaca */
    .card {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
    }

    .table { color: #e2e8f0 !important; }
    .table thead { background: rgba(0, 0, 0, 0.2) !important; }
    .table tbody tr:hover { background: rgba(255, 255, 255, 0.05) !important; }
    td, th { border-color: rgba(255, 255, 255, 0.05) !important; }

    /* Badge */
    .badge-primary { background: var(--accent-blue) !important; color: #020617 !important; }
    .badge-success { background: #10b981 !important; color: white !important; }
</style>
@stop

@section('content_header')
<div class="pb-2">
    <h1 class="font-weight-bold" style="color: white;">
        <i class="fas fa-file-signature" style="color: var(--accent-blue);"></i> Data KRS Mahasiswa
    </h1>
    <small style="color: #94a3b8;">Monitoring pengambilan mata kuliah secara real-time</small>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success border-0 shadow-sm" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">
    {{ session('success') }}
</div>
@endif

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h5 class="mb-0 font-weight-bold" style="color: #e2e8f0;">
            <i class="fas fa-book-open mr-1" style="color: var(--accent-blue);"></i> Daftar KRS Mahasiswa
        </h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>NPM</th>
                        <th>Mahasiswa</th>
                        <th class="text-center">Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($krs as $key => $k)
                    <tr>
                        <td class="text-center align-middle">{{ $key + 1 }}</td>
                        <td class="align-middle">
                            <span class="badge badge-primary">{{ $k->npm }}</span>
                        </td>
                        <td class="align-middle font-weight-bold text-white">{{ $k->mahasiswa->nama ?? '-' }}</td>
                        <td class="text-center align-middle">{{ $k->kode_matakuliah }}</td>
                        <td class="align-middle">{{ $k->matakuliah->nama_matakuliah ?? '-' }}</td>
                        <td class="text-center align-middle">
                            <span class="badge badge-success">{{ $k->matakuliah->sks ?? 0 }} SKS</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data KRS</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-sm-6">
        <div class="card border-0 text-center py-3">
            <div class="card-body">
                <i class="fas fa-book fa-2x mb-2" style="color: var(--accent-blue);"></i>
                <h2 class="font-weight-bold">{{ $krs->count() }}</h2>
                <p class="text-muted small font-weight-bold">TOTAL PENGAMBILAN MK</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card border-0 text-center py-3">
            <div class="card-body">
                <i class="fas fa-graduation-cap fa-2x mb-2" style="color: #10b981;"></i>
                <h2 class="font-weight-bold">{{ $krs->sum(fn($item) => $item->matakuliah->sks ?? 0) }}</h2>
                <p class="text-muted small font-weight-bold">TOTAL SKS DIAMBIL</p>
            </div>
        </div>
    </div>
</div>
@stop