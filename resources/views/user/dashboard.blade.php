@extends('layouts.satoshi')
@section('title', 'User Dashboard')

@section('custom_head')
    <style>
        .icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .foto-hama {
            width: 4.5rem;
            height: 4.5rem;
            object-fit: cover;
            border-radius: .75rem;
            flex-shrink: 0;
        }

        .langkah-nomor {
            width: 2rem;
            height: 2rem;
            flex-shrink: 0;
        }
    </style>
@endsection

@section('content')
    <main class="container-fluid px-3 py-5 p-lg-6 p-xxl-8">
        <div class="mb-6 mb-xl-10">
            <div class="row g-3 align-items-center">
                <div class="col">
                    <h1 class="ls-tight">Dashboard</h1>
                    <p class="text-muted mb-0">Halo, {{ auth()->user()->name }}.</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('user.diagnosa.create') }}" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i> Lakukan Diagnosa
                    </a>
                </div>
            </div>
        </div>

        <div class="vstack gap-3 gap-xl-6">
            @if ($diagnosaTerakhir)
                {{-- Hasil diagnosa terakhir --}}
                <div class="card" style="border-color: var(--x-primary);">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                            <h5 class="mb-0">Hasil Diagnosa Terakhir</h5>
                            <span class="text-xs text-muted">{{ $diagnosaTerakhir->created_at->translatedFormat('d F Y H:i') }}</span>
                        </div>

                        <div class="d-flex flex-wrap gap-4 align-items-start">
                            @if ($diagnosaTerakhir->hama?->foto)
                                <img src="{{ asset($diagnosaTerakhir->hama->foto) }}" alt="{{ $diagnosaTerakhir->nama_hama }}" class="foto-hama">
                            @endif

                            <div class="flex-fill">
                                <div class="h4 mb-2">{{ $diagnosaTerakhir->nama_hama }}</div>

                                @if ($diagnosaTerakhir->id_hama)
                                    <span class="badge bg-{{ $diagnosaTerakhir->keyakinan['warna'] }}">
                                        Keyakinan {{ $diagnosaTerakhir->keyakinan['label'] }} · {{ $diagnosaTerakhir->persentase }}%
                                    </span>
                                @else
                                    <p class="text-sm text-muted mb-0">
                                        Gejala yang dipilih tidak cocok dengan hama mana pun. Coba periksa kembali gejala pada tanaman Anda.
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($diagnosaTerakhir->hama && $diagnosaTerakhir->hama->solusi->isNotEmpty())
                            <h6 class="mt-5 mb-3">Solusi Penanganan</h6>
                            <div class="vstack gap-3">
                                @foreach ($diagnosaTerakhir->hama->solusi->take(2) as $solusi)
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-info">{{ $loop->iteration }}</span>
                                        <p class="text-sm text-muted mb-0">{{ \Illuminate\Support\Str::limit($solusi->solusi, 220) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <a href="{{ route('user.diagnosa.show', $diagnosaTerakhir) }}" class="btn btn-sm btn-neutral mt-5">
                            Lihat detail & semua solusi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @else
                {{-- Panduan untuk user yang belum pernah diagnosa --}}
                <div class="card border-0 bg-primary bg-opacity-10">
                    <div class="card-body p-4 p-lg-6">
                        <h4 class="text-primary mb-2">Mulai Diagnosa Hama Jambu Kristal</h4>
                        <p class="text-muted mb-5">Ketahui hama yang menyerang tanaman Anda dalam 3 langkah mudah:</p>

                        <div class="row g-5">
                            @foreach ([
                                ['judul' => 'Pilih gejala', 'teks' => 'Centang gejala yang Anda temukan pada daun, buah, atau batang tanaman jambu.'],
                                ['judul' => 'Lihat hasil', 'teks' => 'Sistem menghitung kemungkinan hama beserta tingkat keyakinannya.'],
                                ['judul' => 'Terapkan solusi', 'teks' => 'Ikuti saran penanganan yang diberikan untuk hama yang terdeteksi.'],
                            ] as $langkah)
                                <div class="col-md-4">
                                    <div class="d-flex gap-3">
                                        <span class="langkah-nomor rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div>
                                            <div class="fw-semibold text-heading">{{ $langkah['judul'] }}</div>
                                            <div class="text-sm text-muted">{{ $langkah['teks'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="{{ route('user.diagnosa.create') }}" class="btn btn-primary mt-6">
                            <i class="bi bi-search me-2"></i> Mulai Diagnosa Sekarang
                        </a>
                    </div>
                </div>
            @endif

            <div class="row g-3 g-xl-6">
                {{-- Ringkasan + hama yang pernah terdeteksi --}}
                <div class="col-xl-5">
                    <div class="row g-3 mb-5">
                        <div class="col-6">
                            <div class="card h-100">
                                <div class="card-body p-4">
                                    <h6 class="text-muted mb-3">Jumlah Diagnosa</h6>
                                    <span class="h3 fw-bold">{{ $count['diagnosa'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card h-100">
                                <div class="card-body p-4">
                                    <h6 class="text-muted mb-3">Hama Terdeteksi</h6>
                                    <span class="h3 fw-bold">{{ $count['hama'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4">Hama yang Pernah Terdeteksi</h5>
                            <div class="vstack gap-3">
                                @forelse ($hamaTerdeteksi as $item)
                                    <a href="{{ route('user.hama.show', $item['hama']) }}"
                                       class="d-flex justify-content-between align-items-center gap-3">
                                        <span class="text-sm fw-semibold text-heading">
                                            <span class="text-muted">{{ $item['hama']->kode }}</span>
                                            {{ $item['hama']->nama }}
                                        </span>
                                        <span class="badge bg-primary bg-opacity-25 text-primary">{{ $item['jumlah'] }}×</span>
                                    </a>
                                @empty
                                    <p class="text-sm text-muted mb-0">Belum ada hama yang terdeteksi.</p>
                                @endforelse
                            </div>
                            <a href="{{ route('user.hama.index') }}" class="d-inline-block text-xs mt-5">Kenali semua hama jambu kristal →</a>
                        </div>
                    </div>
                </div>

                {{-- Riwayat diagnosa terbaru --}}
                <div class="col-xl-7">
                    <div class="card h-100">
                        <div class="card-body pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Diagnosa Terbaru</h5>
                                <a href="{{ route('user.diagnosa.index') }}" class="text-xs">Lihat semua →</a>
                            </div>
                            <div class="list-group list-group-flush">
                                @forelse($diagnosaTerbaru as $item)
                                    <div class="list-group-item d-flex justify-content-between align-items-center gap-4">
                                        <a href="{{ route('user.diagnosa.show', $item) }}">
                                            <div class="d-flex justify-content-start gap-3">
                                                <div
                                                    class="icon icon-shape rounded-circle icon-sm flex-none w-rem-10 h-rem-10 text-sm bg-primary bg-opacity-25 text-primary">
                                                    @if ($item->hama?->foto)
                                                        <img src="{{ asset($item->hama?->foto) }}" alt="">
                                                    @else
                                                        <i class="bi bi-bug-fill"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="d-block text-heading text-sm fw-semibold">{{ $item->nama_hama }}</span>
                                                    <span class="d-none d-sm-block text-muted text-xs">{{ $item->created_at->translatedFormat('d M Y H:i') }}</span>
                                                </div>
                                            </div>
                                        </a>
                                        @if ($item->id_hama)
                                            <span class="badge bg-{{ $item->keyakinan['warna'] }}">{{ $item->persentase }}% · {{ $item->keyakinan['label'] }}</span>
                                        @endif
                                    </div>
                                @empty
                                    <div class="list-group-item text-center text-sm text-muted">
                                        Belum ada riwayat diagnosa
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
