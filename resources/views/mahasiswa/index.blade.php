@extends('adminlte::page')

@section('title', 'Data Mahasiswa')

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

    /* Button & Badge */
    .btn-primary { background: var(--accent-blue) !important; border: none !important; color: #020617 !important; font-weight: bold; }
    .badge-secondary { background: rgba(255, 255, 255, 0.1) !important; color: #cbd5e1 !important; }
    .btn-outline-info { border-color: var(--accent-blue); color: var(--accent-blue); }
    .btn-outline-info:hover { background: var(--accent-blue); color: #020617; }
</style>
@stop

@section('content_header')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3">
    <div class="mb-3 mb-sm-0">
        <h1 class="font-weight-bold" style="color: white;">
            <i class="fas fa-users" style="color: var(--accent-blue);"></i> Data Mahasiswa
        </h1>
        <small style="color: #94a3b8;">Kelola informasi biodata mahasiswa</small>
    </div>

    <div class="w-100 w-sm-auto">
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-block" style="border-radius: 8px;">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Mahasiswa
        </a>
    </div>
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
        <h3 class="card-title font-weight-bold" style="color: #e2e8f0;">
            <i class="fas fa-list mr-2" style="color: var(--accent-blue);"></i> Daftar Mahasiswa
        </h3>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($mahasiswa as $key => $m)
                    <tr>
                        <td class="text-center align-middle">{{ $key + 1 }}</td>
                        <td class="align-middle"><span class="badge badge-secondary">{{ $m->npm }}</span></td>
                        <td class="align-middle text-white font-weight-bold">{{ $m->nama }}</td>
                        <td class="text-center align-middle">
                            <div class="btn-group">
                                <a href="{{ route('mahasiswa.show', $m->npm) }}" class="btn btn-sm btn-outline-info mx-1" style="border-radius: 6px;">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <a href="{{ route('mahasiswa.edit', $m->npm) }}" class="btn btn-sm btn-outline-secondary mx-1" style="border-radius: 6px;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Belum ada data mahasiswa</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop