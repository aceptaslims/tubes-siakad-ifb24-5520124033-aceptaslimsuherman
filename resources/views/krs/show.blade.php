@extends('adminlte::page')

@section('title', 'Detail KRS')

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
    <i class="fas fa-info-circle" style="color: var(--accent-blue);"></i> Detail KRS
</h1>
@stop

@section('content')

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h3 class="card-title font-weight-bold" style="color: #e2e8f0;">
            <i class="fas fa-file-alt mr-2" style="color: var(--accent-blue);"></i>
            Informasi Data KRS
        </h3>
    </div>

    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="250">NPM</th>
                <td class="text-white">: {{ $krs->npm }}</td>
            </tr>
            <tr>
                <th>Nama Mahasiswa</th>
                <td class="text-white">: {{ $krs->mahasiswa->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kode Mata Kuliah</th>
                <td class="text-white">: {{ $krs->kode_matakuliah }}</td>
            </tr>
            <tr>
                <th>Nama Mata Kuliah</th>
                <td class="text-white">: {{ $krs->matakuliah->nama_matakuliah ?? '-' }}</td>
            </tr>
            <tr>
                <th>SKS</th>
                <td>: <span class="badge" style="background: #10b981; color: white;">{{ $krs->matakuliah->sks ?? 0 }} SKS</span></td>
            </tr>
        </table>
    </div>

    <div class="card-footer border-0" style="background: rgba(0,0,0,0.1);">
        <a href="{{ route('krs.index') }}" class="btn btn-outline-light px-4" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
</div>

@stop