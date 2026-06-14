@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    <i class="bi bi-bar-chart-line"></i>
    Laporan Tugas
</h2>

<div class="row mb-4">

```
<div class="col-md-4">
    <div class="card p-4 text-center shadow">
        <h5>Total Tugas</h5>
        <h1 class="text-primary">
            {{ $totalTasks }}
        </h1>
    </div>
</div>

<div class="col-md-4">
    <div class="card p-4 text-center shadow">
        <h5>Tugas Selesai</h5>
        <h1 class="text-success">
            {{ $completedTasks }}
        </h1>
    </div>
</div>

<div class="col-md-4">
    <div class="card p-4 text-center shadow">
        <h5>Belum Selesai</h5>
        <h1 class="text-danger">
            {{ $pendingTasks }}
        </h1>
    </div>
</div>
```

</div>

<div class="card shadow p-4">

```
<h4 class="mb-3">
    <i class="bi bi-calendar3"></i>
    Jumlah Tugas Berdasarkan Tanggal
</h4>

<table class="table table-bordered table-hover">

    <thead class="table-success">
        <tr>
            <th>Tanggal</th>
            <th>Jumlah Tugas</th>
        </tr>
    </thead>

    <tbody>

    @forelse($reports as $report)

        <tr>
            <td>{{ $report->due_date }}</td>
            <td>{{ $report->total }}</td>
        </tr>

    @empty

        <tr>
            <td colspan="2" class="text-center">
                Belum ada data tugas
            </td>
        </tr>

    @endforelse

    </tbody>

</table>
```

</div>

@endsection
