<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | KONAN BPS</title>
    <meta name="description" content="Sistem Pembuatan Surat Kontrak dan Pesanan BPS Kota Sukabumi">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body class="landing-body">

    <main class="welcome-card">

        <div class="welcome-left">
            <h1>Selamat Datang</h1>
            <p>
                <strong>Konan</strong> adalah sistem terpadu pembuatan surat kontrak
                dan administrasi <strong>BPS Kota Sukabumi</strong>
                yang efisien, cepat, dan terstandarisasi.
            </p>

            <a href="{{ route('login') }}" class="btn-login-landing">
                Mulai Sekarang 
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path></svg>
            </a>

            <div class="version-control">
                <span class="version-brand">KONAN</span>
                <span class="badge">in development</span>
            </div>
        </div>

        <div class="welcome-right">
            <img src="{{ asset('img/logo-bps.png') }}" 
                 alt="Logo BPS" 
                 onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/2/28/Lambang_Badan_Pusat_Statistik_%28BPS%29_Indonesia.svg';">
        </div>

    </main>

</body>
</html>