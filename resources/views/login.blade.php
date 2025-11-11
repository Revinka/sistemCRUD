<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: linear-gradient(to right, #800000, #c0392b);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Poppins", sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            background: #fff;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card-header {
            background: #800000;
            color: #fff;
            text-align: center;
            padding: 1.2rem;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #800000;
            box-shadow: 0 0 5px rgba(128,0,0,0.4);
        }

        .btn-login {
            background-color: #800000;
            color: #fff;
            border-radius: 10px;
            border: none;
            padding: 10px 0;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #a00000;
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            color: #fff;
            font-size: 0.9rem;
            position: absolute;
            bottom: 15px;
            width: 100%;
        }

        .alert {
            border-radius: 8px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="card shadow-lg" style="width: 360px;">
        <div class="card-header">
            <span>Login Admin</span>
        </div>
        <div class="card-body p-4">
            @if(session('error'))
                <div class="alert alert-danger text-center py-2">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login w-100">Masuk</button>
            </form>
        </div>
    </div>

    <footer>
        © {{ date('Y') }} Sistem CRUD Laravel
    </footer>

</body>
</html>
