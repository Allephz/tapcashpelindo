<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tapcash App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
            color: #fff;
            padding-top: 40px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 12px 24px;
            text-decoration: none;
            font-weight: 500;
        }
        .sidebar a.active, .sidebar a:hover {
            background: #34495e;
            color: #fff;
        }
        .sidebar h2 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 40px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-2 sidebar">
            <h2>Tapcash</h2>
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="/master-tipe" class="{{ request()->is('master-tipe') ? 'active' : '' }}">Master Tipe</a>
            <a href="/tambah-tapcash" class="{{ request()->is('tambah-tapcash') ? 'active' : '' }}">Tambah Tapcash</a>
        </div>
        <div class="col-10 py-5">
            @yield('content')
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
