@extends('layouts.app')

@section('content')

<div class="card p-4">

<h2 class="mb-4">
    <i class="bi bi-pencil-square"></i>
    Edit Tugas
</h2>

<form action="/tasks/{{ $task->id }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Judul Tugas</label>
        <input type="text"
               name="title"
               class="form-control"
               value="{{ $task->title }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description"
                  class="form-control"
                  rows="4">{{ $task->description }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Deadline</label>
        <input type="date"
               name="due_date"
               class="form-control"
               value="{{ $task->due_date }}"
               required>
    </div>

    <button class="btn btn-warning">
        <i class="bi bi-arrow-repeat"></i>
        Update
    </button>

    <a href="/tasks" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

</form>

</div>

@endsection