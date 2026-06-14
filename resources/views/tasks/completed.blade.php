@extends('layouts.app')

@section('content')

<h2 class="mb-4">

<i class="bi bi-check-circle-fill text-success"></i>

Daftar Tugas Selesai

</h2>

<div class="card p-4">

<table class="table table-bordered">

<thead class="table-success">

<tr>

<th>Judul</th>
<th>Deskripsi</th>
<th>Deadline</th>

</tr>

</thead>

<tbody>

@foreach($tasks as $task)

<tr>

<td>{{ $task->title }}</td>

<td>{{ $task->description }}</td>

<td>{{ $task->due_date }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection