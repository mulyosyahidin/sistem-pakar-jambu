@extends('layouts.satoshi')
@section('title', 'Kenali Hama')

@section('custom_head')
    <style>
        .kartu-hama-foto {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-top-left-radius: inherit;
            border-top-right-radius: inherit;
        }

        .kartu-hama {
            transition: border-color .15s ease, transform .15s ease;
        }

        .kartu-hama:hover {
            border-color: var(--x-primary);
            transform: translateY(-2px);
        }

        .kartu-hama-foto-kosong {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-top-left-radius: inherit;
            border-top-right-radius: inherit;
        }
    </style>
@endsection

@section('content')
    <main class="container-fluid p-0">
        <div class="px-6 px-lg-7 pt-8 border-bottom pb-5">
            <h1>Kenali Hama</h1>
            <p class="text-sm text-muted mt-2 mb-0">
                Kenali hama yang sering menyerang tanaman jambu kristal, gejala yang ditimbulkan, dan cara penanganannya.
            </p>
        </div>

        <div class="px-6 px-lg-7 py-5">
            <div class="row g-5">
                @forelse ($data as $hama)
                    <div class="col-sm-6 col-lg-4">
                        <a href="{{ route('user.hama.show', $hama) }}" class="card h-100 kartu-hama">
                            @if ($hama->foto)
                                <img src="{{ asset($hama->foto) }}" alt="{{ $hama->nama }}" class="kartu-hama-foto">
                            @else
                                <div class="kartu-hama-foto-kosong bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center">
                                    <i class="bi bi-bug-fill h1 mb-0"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <span class="text-xs text-muted fw-semibold">{{ $hama->kode }}</span>
                                <h5 class="mb-2">{{ $hama->nama }}</h5>
                                @if ($hama->deskripsi)
                                    <p class="text-sm text-muted mb-3">{{ \Illuminate\Support\Str::limit($hama->deskripsi, 110) }}</p>
                                @endif
                                <div class="d-flex gap-3 text-xs text-muted">
                                    <span><i class="bi bi-list-check me-1"></i>{{ $hama->gejala_count }} gejala</span>
                                    <span><i class="bi bi-lightbulb-fill me-1"></i>{{ $hama->solusi_count }} solusi</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted mb-0">Belum ada data hama</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{ $data->links() }}
    </main>
@endsection
