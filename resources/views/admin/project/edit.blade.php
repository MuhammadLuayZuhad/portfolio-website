@extends('layout')

@section('content')

<style>
.edit-container {
    max-width: 700px;
    margin: auto;
    background: #ffffff;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.edit-title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 25px;
    text-align: center;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 13px;
    margin-bottom: 6px;
    color: #64748b;
}

.form-control {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    font-size: 14px;
    transition: 0.2s;
}

.form-control:focus {
    border-color: #38bdf8;
    outline: none;
    box-shadow: 0 0 0 3px rgba(56,189,248,0.2);
}

.preview-img {
    width: 120px;
    border-radius: 10px;
    margin-top: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.btn-update {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.btn-update:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(14,165,233,0.3);
}
</style>

<div class="edit-container">

    <div class="edit-title">Edit Project</div>

    <form action="/admin/project/update/{{ $project->id }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- TITLE -->
        <div class="form-group">
            <label>Judul Project</label>
            <input type="text" name="title" value="{{ $project->title }}" class="form-control">
        </div>

        <!-- CATEGORY -->
        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="category" value="{{ $project->category }}" class="form-control">
        </div>

        <!-- IMAGE PREVIEW -->
        <div class="form-group">
            <label>Gambar Saat Ini</label><br>
            <img src="{{ asset('storage/'.$project->image) }}" class="preview-img">
        </div>

        <!-- UPLOAD IMAGE -->
        <div class="form-group">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <!-- BUTTON -->
        <button type="submit" class="btn-update">
            Update Project
        </button>

    </form>

</div>

@endsection