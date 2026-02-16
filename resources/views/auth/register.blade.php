@extends('layouts.auth')

@section('title', 'Create Account | KONAN')

@section('content')

<style>
    .password-input-wrapper {
        position: relative;
        margin-bottom: 18px; /* Jarak antar input */
    }

    /* Padding kanan agar teks tidak tertutup ikon mata */
    .password-input-wrapper input {
        padding-right: 52px;
        margin-bottom: 0 !important; /* Reset margin input karena dibungkus wrapper */
    }

    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        
        /* --- PERUBAHAN 1: GANTI NONE MENJADI FLEX --- */
        display: flex; /* Agar ikon SELALU MUNCUL */
        
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 50%;
        transition: background-color 0.2s ease, transform 0.15s ease;
        z-index: 10;
    }

    .toggle-password:hover {
        background-color: rgba(148, 163, 184, 0.15);
    }

    .toggle-password:active {
        transform: translateY(-50%) scale(0.95);
    }

    .toggle-password img {
        width: 20px;
        height: 20px;
        pointer-events: none;
        opacity: 0.85;
    }

    /* Style untuk pesan error teks */
    .error-text {
        color: #dc2626; 
        font-size: 0.85rem; 
        margin-top: 5px; 
        margin-bottom: 15px; 
        text-align: left;
        font-weight: 500;
    }
</style>

<div class="login-card">

    <div class="logo-bps">
        <img src="{{ asset('images/logo-bps.png') }}"
             alt="Logo BPS"
             onerror="this.style.display='none'">
    </div>

    <h1>Create an account</h1>
    <p class="subtitle">Enter your details below to create your account</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" placeholder="Nama anda"
               value="{{ old('name') }}" 
               required autofocus
               style="@error('name') border-color: #dc2626; background-color: #fef2f2; @enderror">
        
        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <label>Alamat email</label>
        <input type="email" name="email" placeholder="Contoh@gmail.com"
               value="{{ old('email') }}" 
               required
               style="@error('email') border-color: #dc2626; background-color: #fef2f2; @enderror">

        @error('email')
            <div class="error-text">{{ $message }}</div>
        @enderror

        {{-- === PASSWORD === --}}
        <label>Password</label>
        <div class="password-input-wrapper">
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Minimal 8 karakter"
                   required
                   style="@error('password') border-color: #dc2626; background-color: #fef2f2; @enderror">

            <span class="toggle-password" id="togglePassword1">
                <img src="{{ asset('images/eye-off.png') }}" id="eye1">
            </span>
        </div>
        
        @error('password')
            <div class="error-text">{{ $message }}</div>
        @enderror

        {{-- === CONFIRM PASSWORD === --}}
        <label>Konfirmasi password</label>
        <div class="password-input-wrapper">
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Konfirmasi Password"
                   required> <span class="toggle-password" id="togglePassword2">
                <img src="{{ asset('images/eye-off.png') }}" id="eye2">
            </span>
        </div>

        <button type="submit" class="btn-login" style="margin-top:25px;">
            Create account
        </button>
    </form>

    <div class="signup" style="margin-top:25px;">
        Already have an account?
        <a href="{{ route('login') }}">Log in</a>
    </div>

</div>

<script>
    // Fungsi reusable untuk toggle password
    function initPasswordToggle(inputId, toggleId, eyeId) {
        const input  = document.getElementById(inputId);
        const toggle = document.getElementById(toggleId);
        const eye    = document.getElementById(eyeId);
        
        const iconEyeOpen = "{{ asset('images/eye.png') }}";
        const iconEyeClosed = "{{ asset('images/eye-off.png') }}";

        // --- PERUBAHAN 2: HAPUS LOGIC INPUT EVENT --- 
        // Logic 'input.addEventListener' dihapus agar ikon tidak hilang saat dihapus teksnya.

        // Logic saat ikon diklik (Toggle)
        toggle.addEventListener('click', () => {
            if (input.type === 'password') {
                input.type = 'text';
                eye.src = iconEyeOpen;
            } else {
                input.type = 'password';
                eye.src = iconEyeClosed;
            }
        });
    }

    // Inisialisasi
    initPasswordToggle('password', 'togglePassword1', 'eye1');
    initPasswordToggle('password_confirmation', 'togglePassword2', 'eye2');
</script>

@endsection