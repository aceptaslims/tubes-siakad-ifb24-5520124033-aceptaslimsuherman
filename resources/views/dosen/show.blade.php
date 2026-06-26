@extends('adminlte::page')

@section('title', 'Detail Dosen')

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

    /* Atmosfer dasar ruang observasi */
    .content-wrapper {
        background: radial-gradient(circle at center, var(--bg-nebula), var(--bg-deep) 70%, var(--bg-ocean)) !important;
        position: relative;
        overflow: hidden;
        color: var(--text-main);
    }

    /* Pendaran cahaya pemindai di tengah ruangan */
    .content-wrapper::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: var(--primary-glow);
        border-radius: 50%;
        filter: blur(150px);
        opacity: 0.1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 0;
        pointer-events: none;
    }

    /* Judul Header */
    .content-header h1 {
        color: var(--text-main) !important;
        font-weight: 600;
        text-shadow: 0 0 20px rgba(14, 165, 233, 0.4);
        position: relative;
        z-index: 1;
    }

    .content-header h1 i {
        color: #0ea5e9;
        margin-right: 10px;
    }

    /* Membran Kaca Utama (Tabung Spesimen) */
    .card {
        background: rgba(255, 255, 255, 0.02) !important;
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 16px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    /* Melucuti garis warna biru bawaan (.card-info) */
    .card-info.card-outline, .card-info {
        border-top: none !important;
    }

    .card-header {
        background: rgba(0, 0, 0, 0.3) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    .card-title {
        color: var(--text-main) !important;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Modifikasi Tabel Observasi */
    .table {
        margin-bottom: 0;
        color: var(--text-main);
    }

    /* Menyamarkan garis tabel agar terlihat seperti grid holografis */
    .table-bordered, .table-bordered th, .table-bordered td {
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* Label data (Taksonomi spesimen) */
    .table th {
        background: rgba(0, 0, 0, 0.4) !important;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
        vertical-align: middle;
    }

    /* Isi data (Materi biologis yang diamati) */
    .table td {
        background: rgba(255, 255, 255, 0.01) !important;
        font-size: 16px;
        font-weight: 600;
        color: #e0f2fe !important; /* Biru sangat pucat, hampir putih */
        vertical-align: middle;
    }

    .card-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.05) !important;
        background: rgba(0, 0, 0, 0.2) !important;
    }

    /* Tombol Navigasi */
    .btn-secondary {
        background: rgba(255, 255, 255, 0.05) !important;
        color: var(--text-main) !important;
        border: 1px solid rgba(255, 255, 255