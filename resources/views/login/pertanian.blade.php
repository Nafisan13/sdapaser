<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bidang Pertanian, Kehutanan & Kelautan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center" style="height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h4 class="text-center">Login Bidang<br>
                        </h4>
                        <h1 class="fs-6 text-center mb-4">Pertanian, Kehutanan & Kelautan</h1>

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.process', ['bidang' => 'pertanian']) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required
                                    placeholder="Masukkan email anda">
                            </div>
                            <div class="mb-3">
                                <label>Kata Sandi</label>
                                <input type="password" name="password" class="form-control" required
                                    placeholder="Masukkan kata sandi anda">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Masuk</button>
                            <button type="button" onclick="window.location.href='/'"
                                class="btn btn-secondary w-100 mt-3">Kembali ke Beranda</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
