<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="theme-color" content="#0f766e">

    <title>Daftar — Sistem Pakar Hama Tanaman Jambu Kristal</title>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon/favicon-16x16.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        guava: {
                            leaf: '#0f766e',
                            dark: '#134e4a',
                            soft: '#ccfbf1',
                            fruit: '#f43f5e',
                            cream: '#fff7ed',
                        },
                    },
                    boxShadow: {
                        soft: '0 24px 70px -30px rgba(15, 118, 110, 0.45)',
                    },
                },
            },
        };
    </script>
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(3deg);
            }
        }

        @keyframes float-reverse {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-15px) rotate(-3deg);
            }
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-float-reverse {
            animation: float-reverse 7s ease-in-out infinite;
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.7s ease-out both;
        }

        .animate-fade-in-up-delay {
            animation: fade-in-up 0.7s ease-out 0.15s both;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen flex">

        {{-- Left Panel - Decorative --}}
        <div class="hidden lg:flex lg:w-1/2 xl:w-[55%] relative overflow-hidden bg-guava-cream">
            {{-- Background pattern --}}
            <div
                class="absolute inset-0 -z-0 bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.18),_transparent_34%),linear-gradient(135deg,_rgba(255,255,255,0.92),_rgba(240,253,250,0.76))]">
            </div>

            {{-- Floating blobs --}}
            <div class="absolute -left-10 top-20 h-40 w-40 rounded-full bg-teal-200/60 blur-3xl animate-float"></div>
            <div
                class="absolute right-10 bottom-32 h-56 w-56 rounded-full bg-rose-200/50 blur-3xl animate-float-reverse">
            </div>
            <div class="absolute left-1/2 top-1/3 h-32 w-32 rounded-full bg-teal-100/80 blur-2xl animate-float-reverse">
            </div>

            {{-- Content --}}
            <div class="relative z-10 flex flex-col justify-between p-12 xl:p-20 w-full">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <span
                            class="grid h-11 w-11 place-items-center rounded-full bg-guava-leaf text-white shadow-lg shadow-teal-700/20 transition group-hover:scale-110">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.563.563 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                            </svg>
                        </span>
                        <span class="text-lg font-bold tracking-tight text-guava-dark">Pakar Jambu Kristal</span>
                    </a>
                </div>

                <div class="animate-fade-in-up">
                    <div
                        class="mb-6 inline-flex items-center gap-2 rounded-full border border-teal-200 bg-white/80 px-4 py-2 text-sm font-semibold text-guava-dark shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-guava-fruit"></span>
                        Bergabung Sekarang
                    </div>
                    <h1 class="text-4xl font-black leading-tight tracking-normal text-slate-950 xl:text-5xl">
                        Mulai Diagnosa<br>Hama Tanaman<br>Jambu Kristal Anda
                    </h1>
                    <p class="mt-6 max-w-lg text-lg leading-8 text-slate-600">
                        Daftar untuk mendapatkan akses penuh ke sistem pakar diagnosa hama tanaman jambu kristal
                        berbasis metode VCIRS.
                    </p>
                </div>

                @if (session()->has('status'))
                    <div
                        class="rounded-2xl border border-teal-200 bg-white/80 p-4 text-sm font-semibold text-guava-leaf shadow-sm backdrop-blur">
                        {{ session()->get('status') }}
                    </div>
                @endif

                <div class="animate-fade-in-up-delay">
                    <div
                        class="rounded-2xl border border-white/70 bg-white/90 p-5 shadow-xl shadow-teal-900/10 backdrop-blur max-w-md">
                        <div class="flex items-start gap-3">
                            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-teal-50 text-guava-leaf">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-guava-dark">Gratis & Mudah</p>
                                <p class="mt-1 text-sm text-slate-500">Cukup daftar dengan email, lalu langsung bisa
                                    melakukan diagnosa.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel - Register Form --}}
        <div class="w-full lg:w-1/2 xl:w-[45%] flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md animate-fade-in-up">
                {{-- Mobile Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 mb-10 lg:hidden group">
                    <span
                        class="grid h-11 w-11 place-items-center rounded-full bg-guava-leaf text-white shadow-lg shadow-teal-700/20">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.563.563 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-guava-dark">Pakar Jambu Kristal</span>
                </a>

                {{-- Header --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-black tracking-normal text-slate-950">Buat Akun Baru</h2>
                    <p class="mt-3 text-slate-500">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                            class="font-semibold text-guava-leaf transition hover:text-guava-dark">Login disini</a>
                    </p>
                </div>

                {{-- Form --}}
                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama
                            Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-guava-leaf focus:outline-none focus:ring-2 focus:ring-guava-leaf/20 @error('name') border-red-400 ring-2 ring-red-400/20 @enderror">
                        @error('name')
                            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-guava-leaf focus:outline-none focus:ring-2 focus:ring-guava-leaf/20 @error('email') border-red-400 ring-2 ring-red-400/20 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <input type="password" id="password" name="password" autocomplete="new-password" required
                            class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-guava-leaf focus:outline-none focus:ring-2 focus:ring-guava-leaf/20 @error('password') border-red-400 ring-2 ring-red-400/20 @enderror">
                        @error('password')
                            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation"
                            class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            autocomplete="new-password" required
                            class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-guava-leaf focus:outline-none focus:ring-2 focus:ring-guava-leaf/20 @error('password_confirmation') border-red-400 ring-2 ring-red-400/20 @enderror">
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-guava-leaf px-7 py-3.5 text-base font-bold text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-guava-dark focus:outline-none focus:ring-2 focus:ring-guava-leaf/50 focus:ring-offset-2 active:translate-y-0">
                        Daftar Sekarang
                    </button>
                </form>

                {{-- Back to Home --}}
                <p class="mt-8 text-center text-sm text-slate-400">
                    <a href="{{ route('home') }}"
                        class="font-semibold text-slate-500 transition hover:text-guava-leaf">← Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
