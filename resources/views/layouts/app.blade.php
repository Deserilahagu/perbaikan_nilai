<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background-color:#f4f6f9;
        }

        .navbar{
            background:#198754;
        }

        .sidebar{
            min-height:100vh;
            background:white;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        .menu-link{
            text-decoration:none;
            color:#333;
            display:block;
            padding:12px;
            border-radius:10px;
        }

        .menu-link:hover{
            background:#198754;
            color:white;
        }

        .card{
            border:none;
            border-radius:20px;
            box-shadow:0 3px 10px rgba(0,0,0,.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container-fluid">
        <span class="navbar-brand">
            <i class="bi bi-journal-check"></i>
            Task Manager
        </span>
    </div>
</nav>

<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar p-3">

<h5>Menu</h5>

<a href="/tasks" class="menu-link">
    <i class="bi bi-list-task"></i>
    Daftar Tugas
</a>

<a href="/tasks/create" class="menu-link">
    <i class="bi bi-plus-circle"></i>
    Tambah Tugas
</a>

<a href="/completed" class="menu-link">
    <i class="bi bi-check-circle"></i>
    Tugas Selesai
</a>

<a href="/report" class="menu-link">
    <i class="bi bi-bar-chart"></i>
    Laporan
</a>

</div>

<div class="col-md-10 p-4">

@yield('content')

</div>

</div>
</div>

</body>
</html>