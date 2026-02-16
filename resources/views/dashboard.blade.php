@extends('layouts.main')

@section('title', 'Dashboard Utama')

@section('content')

    {{-- 1. HEADER SELAMAT DATANG --}}
    <div class="welcome-banner">
        <div>
            <h2 style="margin:0; font-weight:700;">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p style="margin-top:5px; opacity:0.8;">Selamat datang di Sistem KONAN BPS Kota Sukabumi.</p>
        </div>
    </div>

    {{-- LOGIKA PEMISAH TAMPILAN --}}
    
    @if(Auth::user()->role == 'admin')
        
        {{-- ======================= --}}
        {{-- TAMPILAN KHUSUS ADMIN --}}
        {{-- ======================= --}}
        
        <h4 style="margin-bottom: 20px; color: #475569; font-weight: 600;">Ringkasan Data</h4>
        
        {{-- Grid Statistik --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
            
            {{-- Card 1: Total User --}}
            {{-- Mengarah ke route 'kelola-pengguna.index' (sesuai web.php Anda) --}}
            <a href="{{ route('kelola-pengguna.index') }}" class="stat-card">
                <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalUser }}</h3> 
                    <p>Total Pengguna</p>
                </div>
            </a>

            {{-- Card 2: Total Template --}}
            {{-- Mengarah ke route 'templates.index' (sesuai resource controller) --}}
            <a href="{{ route('templates.index') }}" class="stat-card">
                <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="bi bi-file-earmark-code"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalTemplate }}</h3>
                    <p>Total Template</p>
                </div>
            </a>

        </div>

    @else

        {{-- ======================= --}}
        {{-- TAMPILAN KHUSUS USER --}}
        {{-- ======================= --}}

        <h4 style="margin-bottom: 20px; color: #475569; font-weight: 600;">Menu Cepat</h4>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px;">
            
            <a href="#" class="action-card">
                <div class="action-icon" style="color: #f59e0b;">
                    <i class="bi bi-cart-plus"></i>
                </div>
                <div class="action-title">Surat Pesanan</div>
                <div class="action-desc">Buat pesanan pengadaan barang</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon" style="color: #3b82f6;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="action-title">Surat Kontrak</div>
                <div class="action-desc">Drafting kontrak kerjasama baru</div>
            </a>

            <a href="#" class="action-card">
                <div class="action-icon" style="color: #10b981;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="action-title">Riwayat Dokumen</div>
                <div class="action-desc">Lihat status dokumen saya</div>
            </a>
            
            <a href="#" class="action-card">
                <div class="action-icon" style="color: #64748b;">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div class="action-title">Pengaturan Profil</div>
                <div class="action-desc">Ubah password & data diri</div>
            </a>

        </div>

    @endif

@endsection