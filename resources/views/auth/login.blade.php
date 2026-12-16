<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Login | EduAssist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="{{ asset('css/eduassist.css') }}"
          rel="stylesheet">

    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            background: white;
        }

        .login-brand {
            width: 48%;
            background: linear-gradient(140deg, #111c35, #1e40af);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .login-form {
            width: 100%;
            max-width: 420px;
        }

        .login-title {
            font-size: clamp(30px, 4vw, 48px);
            font-weight: 800;
            line-height: 1.3;
        }

        @media(max-width: 768px) {
            .login-brand {
                display: none;
            }

            .login-content {
                min-height: 100vh;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-brand">

        <div class="brand">

            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <h4 class="fw-bold mb-0">EduAssist</h4>
                <small>Education Management</small>
            </div>

        </div>

        <div>

            <small class="text-info fw-semibold">
                EDUCATION ASSISTANCE SYSTEM
            </small>

            <h1 class="login-title mt-3">
                Bantuan Tepat.<br>
                Pendidikan Hebat.
            </h1>

            <p class="text-white-50 mt-3 mb-4">
                Digitalisasi proses pengajuan, verifikasi,
                dan penilaian bantuan pendidikan siswa.
            </p>

            @foreach([
                'Administrasi terintegrasi',
                'Penilaian transparan',
                'Proses lebih efisien'
            ] as $feature)

                <div class="mb-3">

                    <i class="bi bi-check-circle-fill text-info me-2"></i>

                    {{ $feature }}

                </div>

            @endforeach

        </div>

        <small class="text-white-50">
            Education Assistance Management System
        </small>

    </div>

    <div class="login-content">

        <div class="login-form">

            <h2 class="fw-bold">Selamat datang</h2>

            <p class="text-muted mb-4">
                Masuk untuk mengakses akun EduAssist Anda.
            </p>

            @if(session('status'))

                <div class="alert alert-success">
                    {{ session('status') }}
                </div>

            @endif

            @if($errors->any())

                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>

            @endif

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Alamat Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="nama@example.com"
                           autocomplete="username"
                           required
                           autofocus>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="togglePassword"
                                aria-label="Tampilkan password">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>

                <div class="form-check mb-4">

                    <input type="checkbox"
                           class="form-check-input"
                           name="remember"
                           id="remember">

                    <label for="remember"
                           class="form-check-label text-muted">
                        Ingat saya
                    </label>

                </div>

                <button class="btn btn-primary w-100 py-3">

                    Masuk ke Dashboard

                    <i class="bi bi-arrow-right ms-2"></i>

                </button>

            </form>

            <div class="text-center text-muted small mt-5">

                &copy; {{ date('Y') }} EduAssist

            </div>

        </div>

    </div>

</div>

<script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    toggle.addEventListener('click', function () {
        const hidden = password.type === 'password';

        password.type = hidden ? 'text' : 'password';

        toggle.innerHTML = hidden
            ? '<i class="bi bi-eye-slash"></i>'
            : '<i class="bi bi-eye"></i>';

        toggle.setAttribute(
            'aria-label',
            hidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

</body>
</html>