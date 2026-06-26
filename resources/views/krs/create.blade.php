@extends('adminlte::page')

@section('title', 'Tambah KRS')

@section('css')
<style>
    :root {
        --bg-deep: #020617;
        --accent-blue: #38bdf8;
    }

    .content-wrapper {
        background: radial-gradient(
            circle at top right,
            #1e1b4b,
            var(--bg-deep)
        ) !important;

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

    .form-control[readonly] {
        background: rgba(255, 255, 255, 0.05) !important;
        cursor: not-allowed;
    }

    label {
        color: #94a3b8;
        font-weight: 500;
    }

    .invalid-feedback {
        display: block;
    }
</style>
@stop

@section('content_header')
<h1 style="color: white;">
    <i class="fas fa-plus-circle"
       style="color: var(--accent-blue);"></i>
    Tambah KRS
</h1>
@stop

@section('content')

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card border-0">
    <form action="{{ route('krs.store') }}" method="POST">
        @csrf

        <div class="card-body p-4">

            <div class="form-group mb-4">
                <label for="npm">NPM</label>

                <input
                    type="text"
                    id="npm"
                    name="npm"
                    class="form-control @error('npm') is-invalid @enderror"
                    value="{{ old('npm', auth()->user()->npm) }}"
                    placeholder="Masukkan NPM"
                    maxlength="20"
                    required
                    {{ auth()->user()->npm ? 'readonly' : '' }}
                >

                @if(auth()->user()->npm)
                    <small class="text-muted">
                        NPM akun mahasiswa yang sedang login
                    </small>
                @else
                    <small class="text-warning">
                        NPM akun belum tersedia. Silakan isi NPM terlebih dahulu.
                    </small>
                @endif

                @error('npm')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="kode_matakuliah">
                    Pilih Mata Kuliah
                </label>

                <select
                    id="kode_matakuliah"
                    name="kode_matakuliah"
                    class="form-control @error('kode_matakuliah') is-invalid @enderror"
                    required
                >
                    <option value="">
                        -- Pilih Mata Kuliah --
                    </option>

                    @foreach($matakuliah as $mk)
                        <option
                            value="{{ $mk->kode_matakuliah }}"
                            {{ old('kode_matakuliah') == $mk->kode_matakuliah ? 'selected' : '' }}
                        >
                            {{ $mk->kode_matakuliah }}
                            -
                            {{ $mk->nama_matakuliah }}
                        </option>
                    @endforeach
                </select>

                @error('kode_matakuliah')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <div
            class="card-footer border-0"
            style="background: rgba(0, 0, 0, 0.1);"
        >
            <a
                href="{{ route('krs.index') }}"
                class="btn btn-outline-light mr-2"
                style="border-radius: 8px;"
            >
                Batal
            </a>

            <button
                type="submit"
                class="btn px-4"
                style="
                    background: var(--accent-blue);
                    color: #020617;
                    border-radius: 8px;
                    font-weight: bold;
                "
            >
                <i class="fas fa-save mr-1"></i>
                Simpan Data
            </button>
        </div>
    </form>
</div>

@stop