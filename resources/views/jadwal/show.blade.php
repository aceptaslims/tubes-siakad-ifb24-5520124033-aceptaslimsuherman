@extends('adminlte::page')

@section('title', 'Detail Jadwal')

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

    /* Panel Kaca Detail */
    .card {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
    }

    .card-header {
        background: rgba(0, 0, 0, 0.2) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* Tabel Detail */
    .table { color: #f8fafc !important; }
    .table th { color: #94a3b8 !important; border-color: rgba(255, 255, 255, 0.05) !important; }
    .table td { border-color: rgba(255, 255, 255, 0.05) !important; }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-info-circle" style="color: var(--accent-blue);"></i> 
    Informasi Detail Jadwal
</h1>
@stop

@section('content')

<div class="card border-0">
    <div class="card-header border-0">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-calendar-alt mr-2" style="color: var(--accent-blue);"></i>
            Data Terpilih
        </h3>
    </div>

    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="250">Mata Kuliah</th>
                <td class="font-weight-bold text-white">: {{ $jadwal->matakuliah->nama_matakuliah ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kode Mata Kuliah</th>
                <td>: {{ $jadwal->kode_matakuliah }}</td>
            </tr>
            <tr>
                <th>Dosen Pengampu</th>
                <td class="text-white">: {{ $jadwal->dosen->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIDN</th>
                <td>: {{ $jadwal->nidn }}</td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td>: <span class="badge" style="background: var(--accent-blue); color: #020617;">{{ $jadwal->kelas }}</span></td>
            </tr>
            <tr>
                <th>Hari</th>
                <td>: {{ $jadwal->hari }}</td>
            </tr>
            <tr>
                <th>Jam</th>
                <td>: {{ substr($jadwal->jam, 0, 5) }} WIB</td>
            </tr>
            <tr>
                <th>Data Dibuat</th>
                <td class="opacity-50">: {{ $jadwal->created_at->format('d M Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="card-footer" style="background: rgba(0,0,0,0.1);">
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary px-4" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>
</div>

@stop