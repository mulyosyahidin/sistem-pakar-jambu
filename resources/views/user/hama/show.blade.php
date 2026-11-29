@extends('layouts.satoshi')
@section('title', $hama->nama)

@section('custom_head')
    <style>
        .foto-hama-detail {
            width: 100%;
            max-width: 22rem;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: .75rem;
        }
    </style>
@endsection

@section('content')
    <main class="container-fluid px-6 pb-10">
        <header class="py-4 border-bottom">
            <div class="d-flex align-items-center gap-4">
                <div>
                    <a href="{{ route('user.hama.index') }}" class="btn-close text-xs"></a>
                </div>
                <div class="vr opacity-20 my-1"></div>
                <h1 class="h4 ls-tight mb-0">
                    <span class="text-muted">{{ $hama->kode }}</span> {{ $hama->nama }}
                </h1>
            </div>
        </header>

        <div class="row g-6 mt-2">
            @if ($hama->foto)
                <div class="col-md-auto">
                    <a href="{{ asset($hama->foto) }}" target="_blank" rel="noopener">
                        <img src="{{ asset($hama->foto) }}" alt="{{ $hama->nama }}" class="foto-hama-detail">
                    </a>
                </div>
            @endif
            <div class="col-md">
                <h5 class="mb-3">Deskripsi</h5>
                <p class="text-muted" style="white-space: pre-line;">{{ $hama->deskripsi ?: 'Belum ada deskripsi.' }}</p>
            </div>
        </div>

        <div class="row g-6 mt-2">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="mb-4">Gejala</h5>
                        <div class="vstack gap-3">
                            @forelse ($hama->gejala as $gejala)
                                <div class="d-flex gap-3">
                                    <i class="bi bi-check2-circle text-primary"></i>
                                    <span class="text-sm">
                                        <span class="text-muted">{{ $gejala->kode }}</span>
                                        {{ $gejala->nama }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-muted mb-0">Belum ada data gejala.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="mb-4">Solusi Penanganan</h5>
                        <div class="vstack gap-4">
                            @forelse ($hama->solusi as $solusi)
                                <div class="d-flex align-items-start gap-3">
                                    <span class="badge bg-info">{{ $loop->iteration }}</span>
                                    <p class="text-sm text-muted mb-0" style="white-space: pre-line;">{{ $solusi->solusi }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-muted mb-0">Belum ada solusi penanganan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 bg-primary bg-opacity-10 mt-6">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <span class="text-sm">Menemukan gejala seperti ini pada tanaman Anda?</span>
                <a href="{{ route('user.diagnosa.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-search me-2"></i> Lakukan Diagnosa
                </a>
            </div>
        </div>
    </main>
@endsection
