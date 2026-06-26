@extends('adminlte::page')

@section('title', 'Edit Mata Kuliah')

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
    <i class="fas fa-edit" style="color: var(--accent-blue);"></i> Edit Mata Kuliah
</h1>
@stop

@section('content')

<div class="card border-0">
    <div class="card-header border-0" style="background: rgba(0,0,0,0.1);">
        <h3 class="card-title font-weight-bold" style="color: #e2e8f0;">
            Form Edit Mata Kuliah
        </h3>
    </div>

    <form action="{{ route('matakuliah.update', $matakuliah->kode_matakuliah) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body p-4">
            
            <div class="form-group mb-4">
                <label>Kode Mata Kuliah</label>
                <input type="text" name="kode_matakuliah" class="form-control" value="{{ $matakuliah->kode_matakuliah }}" required>
            </div>

            <div class="form-group mb-4">
                <label>Nama Mata Kuliah</label>
                <input type="text" name="nama_matakuliah" class="form-control" value="{{ $matakuliah->nama_matakuliah }}" required>
            </div>

            <div class="form-group mb-4">
                <label>SKS</label>
                <input type="number" name="sks" class="form-control" min="1" max="6" value="{{ $matakuliah->sks }}" required>
            </div>

        </div>

        <div class="card-footer border-0" style="background: rgba(0,0,0,0.1);">
            <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-light mr-2" style="border-radius: 8px;">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            <button type="submit" class="btn px-4" style="background: var(--accent-blue); color: #020617; border-radius: 8px; font-weight: bold;">
                <i class="fas fa-save mr-1"></i> Update Data
            </button>
        </div>
    </form>
</div>

@stop