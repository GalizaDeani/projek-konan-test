@extends('layouts.auth')

@section('title', 'Login | KONAN')

@section('content')

<style>

.password-row {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:6px;
}

.password-row label {
    margin-bottom:0;
}

.forgot {
    font-size:13px;
    color:#ff7a00;
    text-decoration:none;
    font-weight:500;
}

.password-input-wrapper {
    position:relative;
}

.password-input-wrapper input {
    padding-right:50px;
}

.toggle-password {
    position:absolute;
    right:14px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    opacity:0.7;
}

.toggle-password img {
    width:18px;
    height:18px;
}

</style>


<div class="login-card">

    <div class="logo-bps">
        <img src="{{ asset('images/logo-bps.png') }}">
    </div>

    <h1>Log in to your account</h1>
    <p class="subtitle">Enter your email and password below to log in</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email address</label>
        <input type="email" name="email" placeholder="email@example.com" required>

        {{-- PASSWORD LABEL + FORGOT INLINE --}}
        <div class="password-row">
            <label>Password</label>
            <a href="{{ route('password.request') }}" class="forgot">
                Forgot your password?
            </a>
        </div>

        <div class="password-input-wrapper">

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Password"
                   required>

            <span class="toggle-password" id="togglePassword">
                <img src="{{ asset('images/eye-off.png') }}" id="eye">
            </span>

        </div>

        <button type="submit" class="btn-login">
            Log in
        </button>

    </form>

    <div class="signup">
        Don’t have an account?
        <a href="{{ route('register') }}">Sign up</a>
    </div>

</div>


<script>

const password = document.getElementById('password');
const toggle   = document.getElementById('togglePassword');
const eye      = document.getElementById('eye');

const iconOpen   = "{{ asset('images/eye.png') }}";
const iconClosed = "{{ asset('images/eye-off.png') }}";

/* ICON MUNCUL SAAT ADA INPUT */
password.addEventListener('input', () => {

    if(password.value.length > 0){
        toggle.style.display = 'block';
    }else{
        toggle.style.display = 'none';
        password.type = 'password';
        eye.src = iconClosed;
    }

});

/* TOGGLE SHOW PASSWORD */
toggle.addEventListener('click', () => {

    if(password.type === 'password'){
        password.type = 'text';
        eye.src = iconOpen;
    } else {
        password.type = 'password';
        eye.src = iconClosed;
    }

});

</script>

@endsection
