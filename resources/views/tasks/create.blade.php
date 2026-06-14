@extends('layouts.app')

@section('content')

<div class="card p-4">

<h2 class="mb-4">
    <i class="bi bi-plus-circle"></i>
    Tambah Tugas
</h2>

<form action="/tasks" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Judul Tugas</label>
        <input type="text"
               name="title"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description"
                  class="form-control"
                  rows="4"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Deadline</label>
        <input type="date"
               name="due_date"
               class="form-control"
               required>
    </div>

    <button class="btn btn-success">
        <i class="bi bi-save"></i>
        Simpan
    </button>

    <a href="/tasks" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

</form>

</div>

@endsection