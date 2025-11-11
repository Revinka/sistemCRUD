<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data | Sistem CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #800000, #c0392b);
            font-family: "Poppins", sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: #800000 !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25);
        }

        .navbar-brand {
            font-weight: 600;
            color: #fff !important;
        }

        .nav-link {
            color: #fff !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffd700 !important;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.01);
        }

        .card h4 {
            color: #800000;
            font-weight: 600;
        }

        .form-label {
            font-weight: 500;
            color: #333;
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

        footer {
            text-align: center;
            color: #fff;
            font-size: 0.9rem;
            margin-top: 40px;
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
                <li class="nav-item"><a class="nav-link" href="{{ route('crud.index') }}">Data</a></li>
                <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{ route('logout') }}">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="col-md-7 mx-auto">
        <div class="card border-0 rounded-4 p-4">
            <h4 class="mb-4 text-center">Edit Data</h4>
            <form action="{{ route('crud.update', $item['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $item['nama'] }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keahlian</label>
                    <input type="text" name="keahlian" class="form-control" value="{{ $item['keahlian'] }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Baru</label>
                    <input type="file" name="foto" class="form-control">
                    @if($item['foto'])
                        <div class="mt-3 text-center">
                            <img src="{{ asset('uploads/'.$item['foto']) }}" width="120" class="rounded-3 shadow-sm border">
                            <p class="text-muted small mt-2">Foto saat ini</p>
                        </div>
                    @endif
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('crud.index') }}" class="btn btn-secondary px-4">Kembali</a>
                    <button type="submit" class="btn btn-custom px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<footer>
    © {{ date('Y') }} Sistem CRUD Laravel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
