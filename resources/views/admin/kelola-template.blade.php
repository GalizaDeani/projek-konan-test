@extends('layouts.main')

@section('content')

<div class="page-container">

    {{-- JUDUL HALAMAN --}}
    <h1 class="page-title">Kelola Template Surat</h1>
    <p class="page-subtitle">Upload dan atur template dokumen (Word) untuk sistem.</p>

    {{-- ALERT MESSAGES --}}
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="search-wrapper">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" class="form-control search-input" onkeyup="searchTable()" placeholder="Cari nama template...">
        </div>
        <span id="searchCount" style="font-size: 13px; color: #6b7280; font-weight: 500;"></span>
    </div>

    {{-- FORM UPLOAD --}}
    <div class="form-card">
        <h3 style="margin:0 0 15px 0; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px; color: #374151;">
            📂 Upload Template Baru
        </h3>
        
        <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            
            <div class="form-group">
                <label>Nama Template</label>
                <input type="text" name="nama_template" class="form-control" required placeholder="Contoh: Surat Kontrak 2024">
            </div>

            <div class="form-group">
                <label>Jenis Dokumen</label>
                <select name="jenis_template" class="form-control">
                    <option value="Kontrak">Surat Kontrak</option>
                    <option value="Pesanan">Surat Pesanan</option>
                </select>
            </div>

            <div class="form-group">
                <label>File Word (.docx)</label>
                <input type="file" name="file_template" class="form-control" required accept=".doc,.docx">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Upload Sekarang</button>
            </div>
        </form>
    </div>

    {{-- TABLE DATA --}}
    <div class="table-container">
        <div style="overflow-x: auto;"> 
            <table class="custom-table" id="templateTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Template</th>
                        <th>Jenis</th>
                        <th>File Asli</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->nama_template }}</strong><br>
                            <small style="color:#9ca3af;">Diupdate: {{ $item->created_at->format('d M Y') }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $item->jenis_template == 'Kontrak' ? 'badge-kontrak' : 'badge-pesanan' }}">
                                {{ $item->jenis_template }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('templates.download', $item->id) }}" class="btn btn-secondary" style="font-size: 11px; padding: 5px 10px;">
                                📄 Download
                            </a>
                        </td>
                        <td style="display: flex; justify-content: center; gap: 8px;">
                            <form action="{{ route('templates.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus template ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#9ca3af;">Belum ada template yang diupload.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div> 
    </div>
</div>

{{-- SCRIPT SEARCH --}}
{{-- JavaScript boleh dibiarkan disini, atau dipindah ke file .js terpisah --}}
<script>
    function searchTable() {
        let input = document.getElementById("searchInput");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("templateTable");
        let tr = table.getElementsByTagName("tr");
        let visibleCount = 0;
        let totalCount = 0;

        for (let i = 1; i < tr.length; i++) { 
            let tdName = tr[i].getElementsByTagName("td")[1]; // Kolom Nama
            
            if (tdName) {
                totalCount++;
                let txtValue = tdName.textContent || tdName.innerText;
                
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    visibleCount++;
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
        
        const counter = document.getElementById("searchCount");
        if(filter !== "") {
            counter.innerText = `Ditemukan ${visibleCount} dari ${totalCount} template`;
        } else {
            counter.innerText = "";
        }
    }
</script>

@endsection