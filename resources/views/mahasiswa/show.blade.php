@extends('adminlte::page')

@section('title', 'Detail Mahasiswa')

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

    .table { color: #f8fafc !important; }
    .table th { color: #94a3b8 !important; border-color: rgba(255, 255, 255, 0.05) !important; }
    .table td { border-color: rgba(255, 255, 255, 0.05) !important; }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-user-graduate" style="color: var(--accent-blue);"></i> Detail Mahasiswa
</h1>
@stop

@section('content')

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h3 class="card-title font-weight-bold" style="color: #e2e8f0;">
            <i class="fas fa-id-card mr-2" style="color: var(--accent-blue);"></i> Informasi Biodata
        </h3>
    </div>

    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="200">NPM</th>
                <td class="text-white">: {{ $mahasiswa->npm }}</td>
            </tr>
            <tr>
                <th>Nama Mahasiswa</th>
                <td class="text-white">: {{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <th>Data Dibuat</th>
                <td class="text-white">: {{ $mahasiswa->created_at->format('d F Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer border-0" style="background: rgba(0,0,0,0.1);">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-light px-4" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
</div>

@stop