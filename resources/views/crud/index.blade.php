<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data CRUD | Sistem CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #800000, #c0392b);
            font-family: "Poppins", sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: #800000 !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .navbar-brand {
            font-weight: 600;
            color: #fff !important;
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: #fff !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffd700 !important;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            background: #fff;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.01);
        }

        .btn-custom {
            background-color: #800000;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #a00000;
            transform: translateY(-2px);
        }

        .table thead {
            background-color: #800000;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        footer {
            text-align: center;
            color: #fff;
            font-size: 0.9rem;
            margin-top: 40px;
        }

        img.rounded-3 {
            border: 2px solid #ddd;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem CRUD</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{ route('logout') }}">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
        <h3 class="fw-semibold">Data Keahlian</h3>
        <a href="{{ route('crud.create') }}" class="btn btn-custom">+ Tambah Data</a>
    </div>

    <div class="card border-0 rounded-4">
        <div class="card-body">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Keahlian</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $item['id'] }}</td>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['keahlian'] }}</td>
                            <td>
                                @if($item['foto'])
                                    <img src="{{ asset('uploads/'.$item['foto']) }}" width="60" class="rounded-3">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('crud.edit', $item['id']) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('crud.delete', $item['id']) }}" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer>
    © {{ date('Y') }} Sistem CRUD Laravel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
