@extends('adminlte::page')

@section('title', 'Tambah KRS')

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

    .form-control {
        background: rgba(0, 0, 0, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 10px !important;
    }

    .form-control:focus {
        border-color: var(--accent-blue) !important;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.3) !important;
    }
</style>
@stop

@section('content_header')
<h1><i class="fas fa-plus-circle" style="color: var(--accent-blue);"></i> Tambah KRS</h1>
@stop

@section('content')

<div class="card border-0">
    <form action="{{ route('krs.store') }}" method="POST">
        @csrf
        <div class="card-body p-4">
            
            <div class="form-group mb-4">
                <label for="npm">NPM</label>
                <input type="text" 
                       id="npm" 
                       name="npm" 
                       class="form-control" 
                       value="{{ auth()->user()->npm }}" 
                       required>
                
                @if(!auth()->user()->npm)
                    <small class="text-warning d-block mt-2">NPM belum tersedia di profil, silakan isi manual.</small>
                @endif
            </div>

            <div class="form-group mb-0">
                <label for="kode_matakuliah">Pilih Mata Kuliah</label>
                <select name="kode_matakuliah" id="kode_matakuliah" class="form-control" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}">{{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="card-footer border-0 bg-transparent pt-0 pb-4 px-4">
            <a href="{{ route('krs.index') }}" class="btn btn-outline-light mr-2">Batal</a>
            <button type="submit" class="btn px-4" style="background: var(--accent-blue); color: #020617; font-weight: bold;">
                <i class="fas fa-save mr-1"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
@stop