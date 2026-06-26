@extends('adminlte::page')

@section('title', 'Tambah Mahasiswa')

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

    .form-control {
        background: rgba(0, 0, 0, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 10px !important;
        padding: 10px 15px;
    }
    
    .form-control:focus {
        background: rgba(0, 0, 0, 0.3) !important;
        border-color: var(--accent-blue) !important;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.3) !important;
    }

    label { color: #94a3b8; font-weight: 500; margin-bottom: 8px; }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-user-plus" style="color: var(--accent-blue);"></i> Tambah Mahasiswa
</h1>
@stop

@section('content')

<div class="card border-0">
    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        <div class="card-body p-4">
            
            <div class="form-group mb-4">
                <label>NPM</label>
                <input type="text" name="npm" class="form-control" placeholder="Masukkan NPM..." required>
            </div>

            <div class="form-group mb-4">
                <label>Nama Mahasiswa</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap..." required>
            </div>

        </div>

        <div class="card-footer border-0" style="background: rgba(0,0,0,0.1);">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-light mr-2" style="border-radius: 8px;">Batal</a>
            <button type="submit" class="btn px-4" style="background: var(--accent-blue); color: #020617; border-radius: 8px; font-weight: bold;">
                <i class="fas fa-save mr-1"></i> Simpan Mahasiswa
            </button>
        </div>
    </form>
</div>

@stop