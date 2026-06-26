@extends('adminlte::page')

@section('title', 'Edit Jadwal')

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

    /* Membran Utama Form */
    .card {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 16px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
    }

    .card-header {
        background: rgba(0, 0, 0, 0.2) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* Input & Select */
    .form-control {
        background: rgba(0, 0, 0, 0.3) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 8px !important;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: rgba(0, 0, 0, 0.4) !important;
        border-color: var(--accent-blue) !important;
        box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2) !important;
    }

    label { color: #94a3b8 !important; }

    /* Tombol */
    .btn-success {
        background: linear-gradient(135deg, #059669, #10b981) !important;
        border: none !important;
        border-radius: 8px !important;
    }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-edit" style="color: var(--accent-blue);"></i> 
    Kalibrasi Data Jadwal
</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Panel Modifikasi Jadwal</h3>
    </div>

    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Mata Kuliah</label>
                    <select name="kode_matakuliah" class="form-control">
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->kode_matakuliah }}" {{ $jadwal->kode_matakuliah == $mk->kode_matakuliah ? 'selected' : '' }}>
                                {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Dosen Pengampu</label>
                    <select name="nidn" class="form-control">
                        @foreach($dosen as $d)
                            <option value="{{ $d->nidn }}" {{ $jadwal->nidn == $d->nidn ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="{{ $jadwal->kelas }}" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Hari</label>
                    <select name="hari" class="form-control">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                            <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label>Jam</label>
                    <input type="time" name="jam" class="form-control" value="{{ $jadwal->jam }}" required>
                </div>
            </div>
        </div>

        <div class="card-footer" style="background: rgba(0,0,0,0.1);">
            <button type="submit" class="btn btn-success px-4">
                <i class="fas fa-save mr-1"></i> Update Data
            </button>
            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary px-4">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </form>
</div>

@stop