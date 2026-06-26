@extends('adminlte::page')

@section('title', 'Data Jadwal')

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

    /* Card sebagai Panel Kaca */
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
    .table-bordered { border: 1px solid rgba(255, 255, 255, 0.05) !important; }
    
    td, th { border-color: rgba(255, 255, 255, 0.05) !important; }

    /* Badge & Tombol */
    .badge-primary { background: var(--accent-blue) !important; color: #020617 !important; }
    .badge.bg-info { background: #6366f1 !important; color: white !important; }
    
    .btn-outline-info { border-color: var(--accent-blue); color: var(--accent-blue); }
    .btn-outline-info:hover { background: var(--accent-blue); color: white; }
</style>
@stop

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="font-weight-bold" style="color: white;">
            <i class="fas fa-calendar-alt" style="color: var(--accent-blue);"></i> Data Jadwal
        </h1>
        <small style="color: #94a3b8;">Navigasi dan alokasi waktu perkuliahan</small>
    </div>
    <a href="{{ route('jadwal.create') }}" class="btn btn-primary shadow-lg px-4 py-2" style="border-radius: 10px;">
        <i class="fas fa-plus-circle"></i> Tambah Jadwal
    </a>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success border-0 shadow-sm" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">
    {{ session('success') }}
</div>
@endif

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Hari</th>
                        <th class="text-center">Jam</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($jadwal as $key => $j)
                    <tr>
                        <td class="text-center align-middle">{{ $key + 1 }}</td>
                        <td class="align-middle font-weight-bold text-white">
                            {{ $j->matakuliah->nama_matakuliah ?? '-' }}
                        </td>
                        <td class="align-middle">{{ $j->dosen->nama ?? '-' }}</td>
                        <td class="text-center align-middle">
                            <span class="badge badge-primary">{{ $j->kelas }}</span>
                        </td>
                        <td class="text-center align-middle">
                            <span class="badge bg-info">{{ $j->hari }}</span>
                        </td>
                        <td class="text-center align-middle">
                            <i class="far fa-clock mr-1 opacity-50"></i>{{ substr($j->jam, 0, 5) }}
                        </td>
                        <td class="text-center align-middle">
                            <div class="btn-group">
                                <a href="{{ route('jadwal.show', $j->id) }}" class="btn btn-sm btn-outline-info mx-1"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('jadwal.edit', $j->id) }}" class="btn btn-sm btn-outline-warning mx-1"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus data?')" class="btn btn-sm btn-outline-danger mx-1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada data jadwal</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop