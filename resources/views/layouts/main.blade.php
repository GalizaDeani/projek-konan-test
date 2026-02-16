<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title','Konan BPS')</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>

:root{
--sidebar-width:260px;
--text-gray:#64748b;
--bg:#f3f4f6;
}

body{
margin:0;
font-family:'Segoe UI';
background:var(--bg);
}

.wrapper{
display:flex;
}

/* ================= SIDEBAR ================= */

.sidebar{
width:260px;
background:#fff;
border-right:1px solid #e5e7eb;
position:fixed;
top:0;
left:0;
height:100vh;
display:flex;
flex-direction:column;
}

/* ⭐ MENU AREA SCROLL (logic tetap) */

.sidebar-scroll{
flex:1;
overflow-y:auto;
padding:20px 12px;
}

.brand-flex{
display:flex;
align-items:center;
gap:8px;
margin-bottom:25px;
font-weight:600;
}

.brand-logo{
width:22px;
}

/* MENU */

.nav-link{
display:flex;
align-items:center;
justify-content:space-between;
padding:10px 14px;
color:var(--text-gray);
border-radius:12px;
margin-bottom:4px;
font-size:14px;
text-decoration:none;
}

.nav-link:hover{
background:#f8fafc;
}

.nav-link.active{
background:#eef2f7;
font-weight:600;
color:#111;
}

.icon-main{
margin-right:10px;
}

/* SUBMENU */

.submenu{
max-height:0;
overflow:hidden;
transition:.3s;
}

.submenu.open{
max-height:200px;
}

.submenu-link{
display:flex;
align-items:center;
padding:8px 14px 8px 40px;
font-size:13px;
color:var(--text-gray);
text-decoration:none;
}

.submenu-link:hover{
background:#f8fafc;
}

.submenu-bullet{
width:5px;
height:5px;
background:#cbd5e1;
border-radius:50%;
margin-right:10px;
}

/* ⭐ PROFILE (tidak hilang lagi) */

.user-profile{
border-top:1px solid #eee;
padding:12px;
display:flex;
align-items:center;
gap:10px;
background:#fff;
}

.avatar{
width:32px;
height:32px;
border-radius:50%;
background:#e2e8f0;
display:flex;
align-items:center;
justify-content:center;
font-weight:600;
}

/* ================= CONTENT ================= */

.main-content{
margin-left:var(--sidebar-width);
padding:30px 35px;
width:100%;
}

</style>
</head>

<body>

<div class="wrapper">

<aside class="sidebar">

<!-- MENU AREA (logic sama) -->
<div class="sidebar-scroll">

<div class="brand-flex">
<img src="{{ asset('images/logo-bps.png') }}" class="brand-logo">
Konan BPS
</div>

<nav>

<a href="{{ route('dashboard') }}"
class="nav-link {{ Request::routeIs('dashboard')?'active':'' }}">
<div><i class="bi bi-grid icon-main"></i>Dashboard</div>
</a>

@auth
@if(Auth::user()->role=='admin')
<a href="{{ route('kelola-pengguna') }}"
class="nav-link {{ Request::routeIs('kelola-pengguna*')?'active':'' }}">
<div><i class="bi bi-people icon-main"></i>Kelola Pengguna</div>
</a>
@endif
@endauth

<a class="nav-link">
<div><i class="bi bi-pen icon-main"></i>Penandatanganan</div>
</a>

<a class="nav-link">
<div><i class="bi bi-envelope icon-main"></i>DIPA</div>
</a>

<a class="nav-link">
<div><i class="bi bi-folder icon-main"></i>Kelola Template</div>
</a>

<div>

<button class="nav-link"
onclick="toggleSubmenu('submenu-dokumen')">

<div>
<i class="bi bi-file-earmark-plus icon-main"></i>
Buat Dokumen
</div>

<i class="bi bi-chevron-right"></i>

</button>

<div id="submenu-dokumen" class="submenu">

<a class="submenu-link">
<span class="submenu-bullet"></span>
Surat Pesanan
</a>

<a class="submenu-link">
<span class="submenu-bullet"></span>
Surat Kontrak
</a>

</div>

</div>

<a class="nav-link">
<div><i class="bi bi-collection icon-main"></i>
Daftar Surat Pesanan
</div>
</a>

</nav>

</div>

<!-- PROFILE (logic tetap) -->
<div class="user-profile">

<div class="avatar">
{{ Auth::check()? substr(Auth::user()->name,0,1):'A' }}
</div>

<div>
{{ Auth::check()? Auth::user()->name:'Admin' }}
</div>

</div>

<form id="logout-form"
action="{{ route('logout') }}"
method="POST">@csrf</form>

</aside>

<main class="main-content">

@yield('content')

</main>

</div>

</body>
</html>
