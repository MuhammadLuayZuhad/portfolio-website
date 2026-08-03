@extends('layout')

@section('content')

<style>
/* ===============================
   FORM ADMIN (MODERN UI)
================================= */

.title {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 5px;
}

.subtitle {
    color: #666;
    margin-bottom: 25px;
}

/* CARD */
.form-card {
    max-width: 600px;
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

/* INPUT */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    margin-bottom: 6px;
    color: #555;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ddd;
    outline: none;
    transition: 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #38bdf8;
}

/* FILE */
.form-group input[type="file"] {
    padding: 8px;
}

/* BUTTON */
.btn {
    background: #38bdf8;
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #0ea5e9;
}

/* BACK */
.back {
    display: inline-block;
    margin-bottom: 20px;
    text-decoration: none;
    color: #38bdf8;
}
</style>


<a href="/admin/project" class="back">← Kembali</a>

<h1 class="title">Tambah Project</h1>
<p class="subtitle">Masukkan data project baru</p>

@if ($errors->any())
    <div style="background:#fee2e2; padding:10px; border-radius:8px; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="form-card">
    <form action="/admin/project/store" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" placeholder="Contoh: Logo Brand Coffee">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="category" placeholder="Contoh: brand / redesign / konten">
        </div>

        

        <div class="form-group">
            <label>Gambar</label>
            <input type="file" name="image">
        </div>

        <button type="submit" class="btn">Simpan Project</button>
    </form>
</div>

@endsection