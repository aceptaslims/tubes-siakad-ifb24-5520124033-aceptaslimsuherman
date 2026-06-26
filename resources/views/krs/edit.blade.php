@extends('adminlte::page')

@section('title', 'Edit KRS')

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
    }
    .form-control:focus {
        background: rgba(0, 0, 0, 0.3) !important;
        border-color: var(--accent-blue) !important;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.3) !important;
    }
    label { color: #94a3b8; font-weight: 500; }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-edit" style="color: var(--accent-blue);"></i> Edit Data KRS
</h1>
@stop

@section('content')

<div class="card border-0">
    <form action="{{ route('krs.update', $krs->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body p-4">
            <div class="form-group mb-4">
                <label>Mahasiswa</label>
                <select name="npm" class="form-control">
                    @foreach($mahasiswa as $m)
                        <option value="{{ $m->npm }}" {{ $krs->npm == $m->npm ? 'selected' : '' }}>
                            {{ $m->npm }} - {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-4">
                <label>Mata Kuliah</label>
                <select name="kode_matakuliah" class="form-control">
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}" {{ $krs->kode_matakuliah == $mk->kode_matakuliah ? 'selected' : '' }}>
                            {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card-footer border-0" style="background: rgba(0,0,0,0.1);">
            <a href="{{ route('krs.index') }}" class="btn btn-outline-light mr-2" style="border-radius: 8px;">Batal</a>
            <button type="submit" class="btn px-4" style="background: var(--accent-blue); color: #020617; border-radius: 8px; font-weight: bold;">
                <i class="fas fa-save mr-1"></i> Update Data
            </button>
        </div>
    </form>
</div>

@stop