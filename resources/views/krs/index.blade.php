@extends('adminlte::page')

@section('title', 'KRS Saya')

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
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
    }

    .table { color: #e2e8f0 !important; }
    .table thead { background: rgba(0, 0, 0, 0.3) !important; }
    td, th { border-color: rgba(255, 255, 255, 0.05) !important; vertical-align: middle !important; }
    
    .stat-card { 
        background: rgba(255, 255, 255, 0.03); 
        border-radius: 15px; 
        padding: 20px; 
        text-align: center; 
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-file-alt" style="color: var(--accent-blue);"></i> Kartu Rencana Studi
</h1>
@stop

@section('content')

<div class="mb-4">
    <a href="{{ route('krs.cetak-pdf') }}" class="btn btn-outline-light">
        <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
    </a>
    <a href="{{ route('krs.create') }}" class="btn btn-primary" style="background: var(--accent-blue); color: var(--bg-deep); border: none; font-weight: bold;">
        <i class="fas fa-plus mr-1"></i> Ambil Mata Kuliah
    </a>
</div>

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h3 class="card-title font-weight-bold"><i class="fas fa-book mr-2" style="color: var(--accent-blue);"></i> Data Pengambilan Mata Kuliah</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th><th>NPM</th><th>Mahasiswa</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($krs as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->npm }}</td>
                    <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                    <td>{{ $item->kode_matakuliah }}</td>
                    <td>{{ $item->matakuliah->nama_matakuliah ?? '-' }}</td>
                    <td>{{ $item->matakuliah->sks ?? '0' }}</td>
                    <td>
                        <form action="{{ route('krs.destroy', $item->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin membatalkan mata kuliah ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">Belum ada data KRS</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card stat-card border-0">
            <i class="fas fa-book fa-2x mb-2" style="color: var(--accent-blue);"></i>
            <h3 class="font-weight-bold">{{ $krs->count() }}</h3>
            <p class="text-muted font-weight-bold">Mata Kuliah Diambil</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card border-0">
            <i class="fas fa-graduation-cap fa-2x mb-2" style="color: #10b981;"></i>
            <h3 class="font-weight-bold">{{ $krs->sum('matakuliah.sks') }}</h3>
            <p class="text-muted font-weight-bold">Total SKS</p>
        </div>
    </div>
</div>

@stop