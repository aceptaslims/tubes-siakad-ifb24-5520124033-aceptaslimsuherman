@extends('adminlte::page')

@section('title', 'Data Mata Kuliah')

@section('css')
<style>
    :root {
        --bg-deep: #020617;
        --accent-blue: #38bdf8;
    }
    .content-wrapper { background: radial-gradient(circle at top right, #1e1b4b, var(--bg-deep)) !important; color: #f8fafc; }
    .card { background: rgba(255, 255, 255, 0.03) !important; backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.05) !important; border-radius: 20px !important; }
    .table { color: #e2e8f0 !important; }
    .table thead { background: rgba(0, 0, 0, 0.2) !important; }
    .table tbody tr:hover { background: rgba(255, 255, 255, 0.05) !important; }
    td, th { border-color: rgba(255, 255, 255, 0.05) !important; }
    .btn-primary { background: var(--accent-blue) !important; border: none !important; color: #020617 !important; font-weight: bold; }
</style>
@stop

@section('content_header')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3">
    <div>
        <h1 class="font-weight-bold" style="color: white;">
            <i class="fas fa-book" style="color: var(--accent-blue);"></i> Data Mata Kuliah
        </h1>
    </div>
    <div>
        <a href="{{ route('matakuliah.create') }}" class="btn btn-primary"><i class="fas fa-plus-circle mr-1"></i> Tambah Mata Kuliah</a>
    </div>
</div>
@stop

@section('content')

{{-- Pastikan @if ini ada di dalam @section('content') --}}
@if(session('success'))
<div class="alert alert-success border-0" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">
    {{ session('success') }}
</div>
@endif

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h3 class="card-title font-weight-bold" style="color: #e2e8f0;">Daftar Mata Kuliah</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($matakuliah as $key => $mk)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $mk->kode_matakuliah }}</td>
                        <td>{{ $mk->nama_matakuliah }}</td>
                        <td>{{ $mk->sks }}</td>
                        <td>
                            <a href="{{ route('matakuliah.show', $mk->kode_matakuliah) }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Data kosong</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop {{-- Pastikan @stop hanya ada satu di akhir untuk menutup section('content') --}}