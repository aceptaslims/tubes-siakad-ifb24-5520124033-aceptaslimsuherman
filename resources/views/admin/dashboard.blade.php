@extends('adminlte::page')

@section('title', 'Dashboard Admin')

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

    /* Menimpa background area konten utama AdminLTE */
    .content-wrapper {
        background: radial-gradient(circle at top right, var(--bg-nebula), var(--bg-deep) 60%, var(--bg-ocean)) !important;
        position: relative;
        overflow: hidden;
    }

    /* Anomali cahaya di latar belakang */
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

    /* Menyesuaikan teks judul header agar menyala */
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

    /* Mekanisme Glassmorphism untuk Panel Metrik 
       Menghapus warna background bawaan Bootstrap (bg-primary, dll)
    */
    .small-box {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
        color: var(--text-main) !important;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    /* Garis neon halus di bagian bawah setiap kotak */
    .small-box::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
        opacity: 0.3;
    }

    /* Modifikasi spesifik untuk warna gradien ikon saat hover */
    .box-dosen::after { background: linear-gradient(90deg, transparent, #38bdf8, transparent); }
    .box-mhs::after { background: linear-gradient(90deg, transparent, #4ade80, transparent); }
    .box-mk::after { background: linear-gradient(90deg, transparent, #facc15, transparent); }
    .box-jadwal::after { background: linear-gradient(90deg, transparent, #f87171, transparent); }

    .small-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 45px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.2) !important;
    }

    .small-box .inner {
        padding: 25px;
    }

    .small-box h3 {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 5px;
        /* Menghapus spasi bawaan AdminLTE */
        white-space: normal; 
    }

    .small-box p {
        font-size: 16px;
        color: var(--text-muted);
        letter-spacing: 0.5px;
    }

    /* Penyesuaian Ikon Background */
    .small-box .icon {
        color: rgba(255, 255, 255, 0.05) !important;
        transition: all 0.3s ease;
    }

    .small-box:hover .icon i {
        transform: scale(1.2) rotate(-5deg);
        color: rgba(255, 255, 255, 0.1) !important;
    }
    
    /* Sembunyikan tautan "More info" bawaan AdminLTE agar lebih bersih (opsional) */
    .small-box-footer {
        display: none !important;
    }
</style>
@stop

@section('content_header')
<h1>
    <i class="fas fa-tachometer-alt"></i>
    Dashboard Admin
</h1>
@stop

@section('content')

<div class="row">
    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="small-box box-dosen">
            <div class="inner">
                <h3>{{ \App\Models\Dosen::count() }}</h3>
                <p>Total Dosen</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="small-box box-mhs">
            <div class="inner">
                <h3>{{ \App\Models\Mahasiswa::count() }}</h3>
                <p>Total Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="small-box box-mk">
            <div class="inner">
                <h3>{{ \App\Models\Matakuliah::count() }}</h3>
                <p>Total Matakuliah</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-12 mb-3">
        <div class="small-box box-jadwal">
            <div class="inner">
                <h3>{{ \App\Models\Jadwal::count() }}</h3>
                <p>Total Jadwal</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>
</div>

@stop