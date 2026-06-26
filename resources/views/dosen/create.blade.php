@extends('adminlte::page')

@section('title', 'Tambah Dosen')

@section('css')
<style>
    :root {
        --primary-glow: #0ea5e9;
        --bg-deep: #020617;
        --bg-ocean: #0f172a;
        --bg-nebula: #1e1b4b;
        --text-main: #f8fafc;
        --text-muted: #94a3b8;
    }

    /* Mengubah atmosfer dasar lingkungan (background) */
    .content-wrapper {
        background: radial-gradient(circle at top right, var(--bg-nebula), var(--bg-deep) 60%, var(--bg-ocean)) !important;
        position: relative;
        overflow: hidden;
        color: var(--text-main);
    }

    /* Anomali cahaya kosmik */
    .content-wrapper::before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: var(--primary-glow);
        border-radius: 50%;
        filter: blur(180px);
        opacity: 0.1;
        top: -20%;
        right: -10%;
        z-index: 0;
        pointer-events: none;
    }

    /* Judul Header */
    .content-header h1 {
        color: var(--text-main) !important;
        font-weight: 600;
        text-shadow: 0 0 20px rgba(56, 189, 248, 0.3);
        position: relative;
        z-index: 1;
    }

    .content-header h1 i {
        color: #38bdf8;
        margin-right: 10px;
    }

    /* Mekanisme Membran Kaca (Card) 
       Mengubah cangkang solid menjadi lapisan transparan 
    */
    .card {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    /* Melucuti garis warna tebal bawaan AdminLTE (.card-primary) */
    .card-primary.card-outline, .card-primary {
        border-top: none !important;
    }

    .card-header {
        background: rgba(0, 0, 0, 0.2) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        color: var(--text-main) !important;
    }

    .card-title {
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .card-body, .card-footer {
        background: transparent !important;
        border-top: none !important;
    }

    .card-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.05) !important;
        background: rgba(0, 0, 0, 0.1) !important;
    }

    /* Mekanisme Reseptor Input 
       Kolom input beristirahat dalam gelap, bereaksi saat disentuh
    */
    label {
        color: var(--text-muted);
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-control {
        background: rgba(0, 0, 0, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: var(--text-main) !important;
        border-radius: 10px;
        padding: 12px 15px;
        height: auto;
        transition: all 0.3s ease;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.2) !important;
    }

    /* Bioluminesensi buatan: Menyala saat mendapat fokus (kursor aktif) */
    .form-control:focus {
        border-color: #38bdf8 !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15) !important;
        background: rgba(0, 0, 0, 0.4) !important;
    }

    /* Katalisator Interaksi (Tombol) 
    */
    .btn {
        border-radius: 10px;
        font-weight: 600;
        padding: 10px 20px;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-success {
        background: linear-gradient(135deg, #059669, #10b981) !important;
        color: white !important;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(16, 185, 129, 0.4);
        background: linear-gradient(135deg, #047857, #059669) !important;
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05) !important;
        color: var(--text-main) !important;
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1) !important;
        transform: translateY(-2px);
    }
</style>
@stop

@section('content_header')
<h1><i class="fas fa-user-plus"></i> Injeksi Data Dosen</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Parameter Entitas Baru</h3>
    </div>

    <form action="{{ route('dosen.store') }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="form-group">
                <label>Nomor Induk Dosen Nasional (NIDN)</label>
                <input type="text"
                       name="nidn"
                       class="form-control"
                       placeholder="Masukkan digit NIDN"
                       required>
            </div>

            <div class="form-group">
                <label>Identitas Lengkap (Nama)</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan nama lengkap beserta gelar"
                       required>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Data
            </button>

            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

@stop