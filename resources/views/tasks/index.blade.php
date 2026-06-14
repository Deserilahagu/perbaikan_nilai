@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    <i class="bi bi-list-task"></i>
    Daftar Tugas
</h2>

<div class="card p-4">

<table class="table table-hover">

<thead class="table-success">

<tr>
<th>Judul</th>
<th>Deskripsi</th>
<th>Tanggal</th>
<th>Status</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

@foreach($tasks as $task)

<tr>

<td>{{ $task->title }}</td>

<td>{{ $task->description }}</td>

<td>{{ $task->due_date }}</td>

<td>

@if($task->is_completed)

<span class="badge bg-success">
Selesai
</span>

@else

<span class="badge bg-warning">
Belum
</span>

@endif

</td>

<td>

<a href="/tasks/{{$task->id}}/edit"
class="btn btn-primary btn-sm">

<i class="bi bi-pencil"></i>

</a>

<form action="/tasks/{{$task->id}}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</button>

</form>

@if(!$task->is_completed)

<form action="/tasks/{{$task->id}}/complete"
method="POST"
style="display:inline">

@csrf
@method('PUT')

<button class="btn btn-success btn-sm">

<i class="bi bi-check2"></i>

</button>

</form>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection