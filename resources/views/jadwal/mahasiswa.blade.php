@extends('adminlte::page')

@section('title', 'Jadwal Kuliah')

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

    /* Tabel yang elegan */
    .table { color: #e2e8f0 !important; }
    .table thead { background: rgba(0, 0, 0, 0.2) !important; }
    .table tbody tr:hover { background: rgba(255, 255, 255, 0.05) !important; }
    td, th { border-color: rgba(255, 255, 255, 0.05) !important; }

    /* Badge */
    .badge-success { background: #059669 !important; color: white !important; }
    .badge-primary { background: var(--accent-blue) !important; color: #020617 !important; }
    .badge-info { background: #6366f1 !important; color: white !important; }
</style>
@stop

@section('content_header')
<div class="pb-2">
    <h1 class="font-weight-bold" style="color: white;">
        <i class="fas fa-calendar-alt" style="color: var(--accent-blue);"></i> Jadwal Kuliah
    </h1>
    <small style="color: #94a3b8;">Sistem Informasi Akademik Mahasiswa</small>
</div>
@stop

@section('content')

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h3 class="card-title font-weight-bold" style="color: #e2e8f0;">
            <i class="fas fa-clock mr-1" style="color: var(--accent-blue);"></i> Daftar Perkuliahan
        </h3>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th>Dosen</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Hari</th>
                        <th class="text-center">Jam</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($jadwal as $key => $j)
                    <tr>
                        <td class="text-center align-middle">{{ $key + 1 }}</td>
                        <td class="align-middle font-weight-bold text-white">
                            {{ $j->matakuliah->nama_matakuliah ?? '-' }}
                        </td>
                        <td class="text-center align-middle">
                            <span class="badge badge-success">{{ $j->matakuliah->sks ?? 0 }} SKS</span>
                        </td>
                        <td class="align-middle">{{ $j->dosen->nama ?? '-' }}</td>
                        <td class="text-center align-middle">
                            <span class="badge badge-primary">{{ $j->kelas }}</span>
                        </td>
                        <td class="text-center align-middle">
                            <span class="badge badge-info">{{ $j->hari }}</span>
                        </td>
                        <td class="text-center align-middle text-white">
                            <i class="far fa-clock mr-1" style="color: var(--accent-blue);"></i>{{ substr($j->jam, 0, 5) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada jadwal perkuliahan</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop