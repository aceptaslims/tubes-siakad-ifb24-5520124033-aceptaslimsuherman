@extends('adminlte::page')

@section('title', 'Dashboard')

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

    .stat-card { transition: transform 0.3s ease; }
    .stat-card:hover { transform: translateY(-5px); }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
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
                <h3 class="font-weight-bold">{{ \App\Models\Krs::where('npm', auth()->user()->npm)->count() }}</h3>
                <p class="text-muted small font-weight-bold">TOTAL MATA KULIAH</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 p-3 text-center">
                <i class="fas fa-calculator fa-2x mb-2" style="color: #10b981;"></i>
                <h3 class="font-weight-bold">{{ \App\Models\Matakuliah::sum('sks') }}</h3>
                <p class="text-muted small font-weight-bold">TOTAL SKS</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card border-0 p-3 text-center">
                <i class="fas fa-calendar fa-2x mb-2" style="color: #f59e0b;"></i>
                <h3 class="font-weight-bold">{{ \App\Models\Jadwal::count() }}</h3>
                <p class="text-muted small font-weight-bold">TOTAL JADWAL</p>
            </div>
        </div>
    </div>

    <div class="card border-0 mt-3">
        <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
            <h3 class="card-title font-weight-bold"><i class="fas fa-user-circle mr-2" style="color: var(--accent-blue);"></i> Profil Mahasiswa</h3>
        </div>
        <div class="card-body">
            <p><b>Nama :</b> {{ auth()->user()->name }}</p>
            <p><b>Email :</b> {{ auth()->user()->email }}</p>
            <p><b>Role :</b> <span class="badge badge-info">Mahasiswa</span></p>
        </div>
    </div>
@else
    <div class="card border-0 p-5 text-center">
        <h3>Selamat Datang, Admin</h3>
        <p>Gunakan menu di samping untuk mengelola data akademik.</p>
    </div>
@endif

@stop