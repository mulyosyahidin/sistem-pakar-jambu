<!doctype html>
<html data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="color-scheme" content="dark light">

    <title>Buat Password Baru</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/icon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon/apple-touch-icon.png') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/themes/satoshi/css/main.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/themes/satoshi/css/utility.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f=satoshi@900,700,500,300,401,400&amp;display=swap">

    @vite(['resources/js/app.js'])
</head>
<body>
<div class="row g-0 justify-content-center gradient-bottom-right start-purple middle-indigo end-pink">
    <div
        class="col-md-6 col-lg-5 col-xl-5 position-fixed start-0 top-0 vh-100 overflow-y-hidden d-none d-lg-flex flex-lg-column">
        <div class="p-12 py-xl-10 px-xl-20">
            <a class="d-inline-flex align-items-center gap-3" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/icon.svg') }}" class="h-rem-10 w-rem-10 rounded-circle" alt="Logo Pakar Jambu Kristal">
                <span class="h4 fw-bolder text-white mb-0">Pakar Jambu Kristal</span>
            </a>
            <div class="mt-16"><h1 class="ls-tight fw-bolder display-6 text-white mb-5">
                    Selamat Datang di Sistem Pakar Diagnosa Hama Tanaman Jambu
                </h1>
                <p class="text-white text-opacity-75 pe-xl-24">
                    Login untuk melakukan diagnosa secara mandiri.
                </p></div>
        </div>
        <div class="mt-auto ps-16 ps-xl-20">
            <img src="{{ asset('assets/themes/satoshi/img/marketing/shot-1.png') }}"
                 class="img-fluid rounded-top-start-4" alt="...">
        </div>
    </div>
    <div
        class="col-12 col-md-12 col-lg-7 offset-lg-5 min-vh-100 overflow-y-auto d-flex flex-column justify-content-center position-relative bg-body rounded-top-start-lg-4 border-start-lg shadow-soft-5">
        <div class="w-md-50 mx-auto px-10 px-md-0 py-10">
            <div class="mb-10">
                <a class="d-inline-flex d-lg-none align-items-center gap-3 mb-10" href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/icon.svg') }}" class="h-rem-10 w-rem-10 rounded-circle" alt="Logo Pakar Jambu Kristal">
                    <span class="h4 fw-bolder text-heading mb-0">Pakar Jambu Kristal</span>
                </a>
                <h1 class="ls-tight fw-bolder h3">Buat Password Baru</h1>
                <div class="mt-3 text-sm text-muted">
                    <span>Silahkan membuat password baru untuk akun Anda</span>
                </div>
            </div>
            <form action="{{ route('password.store') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-5">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                           name="email" value="{{ old('email', $request->email) }}" required readonly>

                    @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <div class="d-flex justify-content-between gap-2 mb-2 align-items-center">
                        <label class="form-label mb-0" for="password">Password</label>
                    </div>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" autocomplete="current-password" required>

                    @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <div class="d-flex justify-content-between gap-2 mb-2 align-items-center">
                        <label class="form-label mb-0" for="password-confirmation">Konfirmasi Password Baru</label>
                    </div>
                    <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
                           id="password-confirmation" autocomplete="current-password" required>

                    @error('password_confirmation')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div>
                    <input type="submit" value="Buat Password Baru" class="btn btn-dark w-100">
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
