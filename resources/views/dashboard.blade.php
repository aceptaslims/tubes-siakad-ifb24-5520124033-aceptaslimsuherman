@extends('adminlte::page')

@section('title', 'Dashboard')

@section('css')
<style>
    :root {
        --bg-navy: #0f172a;
        --accent-blue: #3b82f6;
        --card-white: #ffffff;
        --text-dark: #1e293b;
    }

    .content-wrapper {
        background: var(--bg-navy) !important;
        color: #f8fafc;
    }

    .card {
        background: var(--card-white) !important;
        color: var(--text-dark) !important;
        border: none !important;
        border-radius: 15px !important;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .stat-card { transition: transform 0.3s ease; }
    .stat-card:hover { transform: translateY(-5px); }

    .card-profile-header {
        background: var(--bg-navy) !important;
        color: var(--card-white) !important;
        border-top-left-radius: 15px !important;
        border-top-right-radius: 15px !important;
    }
</style>
@stop

@section('content_header')
<h1 style="color: white; font-weight: bold;">
    <i class="fas fa-tachometer-alt" style="color: var(--accent-blue);"></i> 
    Dashboard {{ auth()->user()->role == 'mahasiswa' ? 'Mahasiswa' : 'Admin' }}
</h1>
@stop

@section('content')

@if(auth()->user()->role == 'mahasiswa')
    <div class="row">
        <div class="col-md-4">
            <div class="card stat-card border-0 p-3 text-center">
                <i class="fas fa-book fa-2x mb-2" style="color: var(--accent-blue);"></i>
                <h3 class="font-weight-bold" style="color: var(--bg-navy);">{{ \App\Models\Krs::where('npm', auth()->user()->npm)->count() }}</h3>
                <p class="text-muted small font-weight-bold">TOTAL MATA KULIAH</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 p-3 text-center">
                <i class="fas fa-calculator fa-2x mb-2" style="color: var(--bg-navy);"></i>
                <h3 class="font-weight-bold" style="color: var(--bg-navy);">{{ \App\Models\Matakuliah::sum('sks') }}</h3>
                <p class="text-muted small font-weight-bold">TOTAL SKS</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 p-3 text-center">
                <i class="fas fa-calendar fa-2x mb-2" style="color: var(--accent-blue);"></i>
                <h3 class="font-weight-bold" style="color: var(--bg-navy);">{{ \App\Models\Jadwal::count() }}</h3>
                <p class="text-muted small font-weight-bold">TOTAL JADWAL</p>
            </div>
        </div>
    </div>

    <div class="card border-0 mt-3">
        <div class="card-header border-0 card-profile-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-user-circle mr-2" style="color: var(--accent-blue);"></i> Profil Mahasiswa</h3>
        </div>
        <div class="card-body">
            <p><b>Nama :</b> {{ auth()->user()->name }}</p>
            <p><b>Email :</b> {{ auth()->user()->email }}</p>
            <p><b>Role :</b> <span class="badge" style="background-color: var(--bg-navy); color: white;">Mahasiswa</span></p>
        </div>
    </div>
@else
    <div class="card border-0 p-5 text-center">
        <h3 style="color: var(--bg-navy); font-weight: bold;">Selamat Datang, Admin</h3>
        <p class="text-muted">Gunakan menu di samping untuk mengelola data akademik.</p>
    </div>
@endif

@stop