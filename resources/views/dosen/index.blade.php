@extends('adminlte::page')

@section('title', 'Data Dosen')

@section('css')
<style>
    :root {
        --primary-glow: #0ea5e9;
        --bg-deep: #020617;
        --bg-ocean: #0f172a;
        --bg-nebula: #1e1b4b;
        --text-main: #f8fafc;
        --text-muted: #94a3b8;
    }

    /* Atmosfer dasar ruangan */
    .content-wrapper {
        background: radial-gradient(circle at top left, var(--bg-nebula), var(--bg-deep) 50%, var(--bg-ocean)) !important;
        position: relative;
        overflow: hidden;
        color: var(--text-main);
    }

    /* Cahaya latar untuk kedalaman spasial */
    .content-wrapper::before {
        content: '';
        position: absolute;
        width: 600px;
        height: 600px;
        background: var(--primary-glow);
        border-radius: 50%;
        filter: blur(200px);
        opacity: 0.08;
        top: 10%;
        left: 20%;
        z-index: 0;
        pointer-events: none;
    }

    /* Modifikasi Teks Header */
    .content-header h1 {
        color: var(--text-main) !important;
        text-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
        position: relative;
        z-index: 1;
    }
    
    .content-header .text-muted {
        color: var(--text-muted) !important;
        position: relative;
        z-index: 1;
    }

    /* Membran Utama (Card) */
    .card {
        background: rgba(255, 255, 255, 0.02) !important;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.05) !important;
        position: relative;
        z-index: 1;
    }

    .card-header {
        background: rgba(0, 0, 0, 0.2) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    .card-title {
        color: var(--text-main) !important;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Sinyal Peringatan/Sukses (Alert) */
    .alert-success {
        background: rgba(16, 185, 129, 0.1) !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
        color: #34d399 !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.1);
        position: relative;
        z-index: 1;
    }

    /* Matriks Observasi (Tabel) */
    .table {
        color: var(--text-main) !important;
        margin-bottom: 0;
    }

    /* Struktur Grid Transparan */
    .table-bordered th, .table-bordered td {
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    .table thead th {
        background: rgba(0, 0, 0, 0.3) !important;
        border-bottom: 2px solid rgba(56, 189, 248, 0.2) !important;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
    }

    /* Efek Radar saat Kursor Menyapu Baris */
    .table-hover tbody tr {
        transition: background-color 0.3s ease;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    /* Teks Dinamis Tabel */
    .table td.text-dark {
        color: var(--text-main) !important;
    }

    /* Pendaran Lencana (Badge NIDN) */
    .badge.bg-info {
        background: rgba(56, 189, 248, 0.1) !important;
        border: 1px solid rgba(56, 189, 248, 0.3);
        color: #38bdf8 !important;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.2);
    }

    /* Instrumen Aksi (Tombol-tombol) */
    .btn-primary {
        background: linear-gradient(135deg, #0284c7, #3b82f6) !important;
        border: none !important;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
    }

    /* Rekayasa Tombol Outline Menjadi Kaca Berpendar */
    .btn-outline-info, .btn-outline-warning, .btn-outline-danger {
        background: rgba(0, 0, 0, 0.2) !important;
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
    }

    /* Tombol Detail (Mata - Biru) */
    .btn-outline-info {
        border: 1px solid rgba(56, 189, 248, 0.3) !important;
        color: #38bdf8 !important;
    }
    .btn-outline-info:hover {
        background: rgba(56, 189, 248, 0.15) !important;
        box-shadow: 0 0 15px rgba(56, 189, 248, 0.4);
    }

    /* Tombol Edit (Kuning/Amber) */
    .btn-outline-warning {
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
        color: #f59e0b !important;
    }
    .btn-outline-warning:hover {
        background: rgba(245, 158, 11, 0.15) !important;
        box-shadow: 0 0 15px rgba(245, 158, 11, 0.4);
    }

    /* Tombol Hapus (Merah) */
    .btn-outline-danger {
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
        color: #ef4444 !important;
    }
    .btn-outline-danger:hover {
        background: rgba(239, 68, 68, 0.15) !important;
        box-shadow: 0 0 15px rgba(239, 68, 68, 0.4);
    }
</style>
@stop

@section('content_header')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 pb-sm-0" style="position: relative; z-index: 1;">
    <div class="mb-3 mb-sm-0">
        <h1 class="mb-0 font-weight-bold" style="font-size: calc(1.5rem + 1vw);">
            <i class="fas fa-user-tie" style="color: #38bdf8;"></i> 
            Pangkalan Data Dosen
        </h1>
        <small class="text-muted">Pemantauan dan Manajemen Entitas Pengajar</small>
    </div>

    <div class="w-100 w-sm-auto">
        <a href="{{ route('dosen.create') }}" class="btn btn-primary btn-block d-sm-inline-block" style="border-radius: 10px;">
            <i class="fas fa-plus-circle"></i> Injeksi Entitas Baru
        </a>
    </div>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle mr-1"></i>
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" style="color: #34d399; text-shadow: none;">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="card border-0">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list mr-1" style="color: #38bdf8;"></i>
            Matriks Populasi Dosen
        </h3>
    </div>

    <div class="card-body p-0 p-sm-3"> 
        <div class="table-responsive w-full" style="overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 10px;">
            <table class="table table-bordered table-hover" style="min-width: 600px; width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th width="180">NIDN</th>
                        <th>Nama Dosen</th>
                        <th class="text-center" width="150">Instrumen</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($dosen as $key => $d)
                    <tr>
                        <td class="text-center align-middle">{{ $key + 1 }}</td>

                        <td class="align-middle font-weight-bold">
                            <span class="badge bg-info px-2 py-1" style="font-size: 90%; border-radius: 6px;">
                                {{ $d->nidn }}
                            </span>
                        </td>

                        <td class="align-middle font-weight-bold">
                            {{ $d->nama }}
                        </td>

                        <td class="text-center align-middle">
                            <div class="btn-group" role="group">
                                <a href="{{ route('dosen.show', $d->nidn) }}"
                                   class="btn btn-outline-info btn-sm mx-1" style="border-radius: 8px;" title="Pindai Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('dosen.edit', $d->nidn) }}"
                                   class="btn btn-outline-warning btn-sm mx-1" style="border-radius: 8px;" title="Modifikasi">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('dosen.destroy', $d->nidn) }}"
                                      method="POST"
                                      style="display:inline">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Inisiasi protokol penghapusan entitas. Lanjutkan?')"
                                            class="btn btn-outline-danger btn-sm mx-1" style="border-radius: 8px;" title="Terminasi">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="fas fa-satellite-dish fa-2x mb-3" style="color: rgba(255,255,255,0.2); animation: pulse 2s infinite;"></i>
                            <br>
                            <strong style="color: var(--text-muted);">Sistem radar tidak mendeteksi adanya data dosen.</strong>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop