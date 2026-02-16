@extends('layouts.dashboard')

@section('content')

<style>

/* ================= LAYOUT ================= */

.page-container{
    max-width:1000px;
    margin:0 auto;
    padding:10px 10px;
}

.page-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:4px;
}

.page-subtitle{
    color:#6b7280;
    margin-bottom:22px;
}

/* ================= ICON ================= */

.icon-img{object-fit:contain;}
.icon-search{width:14px;height:14px;}
.icon-plus{width:18px;height:18px;}

.title-with-icon{
    display:flex;
    align-items:center;
    gap:8px;
    cursor:pointer;
}

/* ================= SEARCH ================= */

.search-wrapper{
    margin-bottom:18px;
}

.search-box{
    position:relative;
    width:100%;
    max-width:350px;
}

.search-icon{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    opacity:.6;
}

.search-input{
    width:100%;
    padding:10px 14px 10px 40px;
    border:1px solid #e5e7eb;
    border-radius:8px;
    outline:none;
}

/* ================= CARD ================= */

.form-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:18px;
    margin-bottom:20px;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
}

/* ================= FORM ================= */

.form-control{
    width:100%;
    padding:8px 12px;
    border:1px solid #d1d5db;
    border-radius:6px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
    align-items:end;
}

.btn-primary{
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
    padding:9px 15px;
    font-weight:600;
    cursor:pointer;
}

</style>

<div class="page-container">

<h1 class="page-title">Kelola Pengguna</h1>
<p class="page-subtitle">Tambah, pantau, dan kelola akses pengguna aplikasi.</p>

{{-- SEARCH --}}
<div class="search-wrapper">

    <div class="search-box">

        <img src="{{ asset('images/search.png') }}" class="icon-img icon-search search-icon">

        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Cari nama atau email..."
        >

    </div>

</div>

{{-- HEADER TAMBAH USER --}}
<div class="form-card">

    <h4 class="title-with-icon" onclick="toggleForm()">

        <img src="{{ asset('images/plus.png') }}" class="icon-img icon-plus">

        Tambah Pengguna Baru

    </h4>

</div>

{{-- FORM CREATE --}}
<div class="form-card" id="createForm" style="display:none;">

<form action="{{ route('kelola-pengguna.store') }}" method="POST" class="form-grid">

@csrf

<div>
<label>Nama Lengkap</label>
<input type="text" name="name" class="form-control" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div>
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div>
<label>Role</label>
<select name="role" class="form-control">
<option value="user">User Biasa</option>
<option value="admin">Admin</option>
</select>
</div>

<div>
<button type="submit" class="btn-primary">Simpan Data</button>
</div>

</form>

</div>

</div>

<script>

function toggleForm(){

    let form=document.getElementById("createForm");

    if(form.style.display==="none" || form.style.display===""){
        form.style.display="block";
    }else{
        form.style.display="none";
    }

}

</script>

@endsection
