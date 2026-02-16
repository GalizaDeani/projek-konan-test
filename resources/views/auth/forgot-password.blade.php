@extends('layouts.login&register')

@section('title','Forgot Password')

@section('content')

<div class="login-card">

<h2>Forgot your password?</h2>

<p>Masukkan email kamu untuk reset password.</p>

<form>

<label>Email</label>

<input type="email" placeholder="email@example.com">

<button class="btn-login" type="submit">
Kirim Link Reset
</button>

</form>

</div>

@endsection
