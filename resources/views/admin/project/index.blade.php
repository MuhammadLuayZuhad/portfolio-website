@extends('layout')

@section('content')

<style>
/* ===============================
   ADMIN PROJECT (MODERN UI)
================================= */

.title {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
}

.subtitle {
    color: #666;
    margin-bottom: 25px;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

/* BUTTON */
.btn {
    background: #38bdf8;
    color: white;
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    background: #0ea5e9;
}

/* TABLE WRAP */
.table-wrap {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

/* HEADER TABLE */
th {
    text-align: left;
    padding: 12px;
    font-size: 14px;
    color: #888;
    border-bottom: 1px solid #eee;
}

/* DATA */
td {
    padding: 12px;
    border-bottom: 1px solid #f1f1f1;
}

/* IMAGE */
td img {
    border-radius: 8px;
    object-fit: cover;
}

/* ROW HOVER */
tr:hover {
    background: #f9fafb;
}

/* ACTION BUTTON */
.action a {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-right: 5px;
}

/* EDIT */
.edit {
    background: #e0f2fe;
    color: #0284c7;
}

/* DELETE */
.delete {
    background: #fee2e2;
    color: #dc2626;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    table {
        font-size: 12px;
    }
}
</style>


<div class="header">
    <div>
        <h1 class="title">Admin Project</h1>
        <p class="subtitle">Kelola data project kamu</p>
    </div>

    <a href="/admin/project/create" class="btn">
        + Tambah Project
    </a>
</div>


<div class="table-wrap">
    <table>
        <tr>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Gambar</th>   

            <th>Aksi</th>
        </tr>

        @foreach($projects as $p)
        <tr>
            <td>{{ $p->title }}</td>
            <td>{{ $p->category }}</td>
            <td>
                <img src="{{ asset('storage/'.$p->image) }}" width="80">
            </td>
            <td class="action">
                <a href="/admin/project/edit/{{ $p->id }}" class="edit">Edit</a>
                <a href="/admin/project/delete/{{ $p->id }}" class="delete">Hapus</a>
            </td>
        </tr>
        @endforeach

    </table>
</div>

@endsection