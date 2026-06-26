@extends('adminlte::page')

@section('title', 'Edit Dosen')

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

    /* Mengubah atmosfer dasar lingkungan */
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
        text-shadow: 0 0 20px rgba(245, 158, 11, 0.3); /* Pendaran oranye halus */
        position: relative;
        z-index: 1;
    }

    .content-header h1 i {
        color: #f59e0b; /* Warna ikon menyesuaikan mode edit */
        margin-right: 10px;
    }

    /* Mekanisme Membran Kaca (Card) */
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

    /* Melucuti garis warna tebal bawaan AdminLTE */
    .card-warning.card-outline, .card-warning {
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
        background