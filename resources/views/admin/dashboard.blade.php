@extends('layouts.satoshi')
@section('title', 'Admin Dashboard')

@section('custom_head')
    <style>
        .icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        /* Satoshi tidak menyediakan row-cols-xl-5 */
        @media (min-width: 1200px) {
            .row-cols-xl-5 > * {
                flex: 0 0 auto;
                width: 20%;
            }
        }

        .progress-tipis {
            height: .5rem;
        }

        .chip-link {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .15rem .6rem;
            border-radius: 50rem;
            font-size: .75rem;
            border: 1px solid var(--x-border-color);
            color: var(--x-heading-color);
        }

        .chip-link:hover {
            border-color: var(--x-primary);
            color: var(--x-primary);
        }
    </style>
@endsection

@section('content')
    <main class="container-fluid px-3 py-5 p-lg-6 p-xxl-8">
        <div class="mb-6 mb-xl-10">
            <div class="row g-3 align-items-center">
                <div class="col">
                    <h1 class="ls-tight">Admin Dashboard</h1>
                </div>
                <div class="col-auto">
                    <div class="hstack gap-1" role="group" aria-label="Rentang waktu">
                        @foreach ($pilihanRentang as $hari)
                            <a href="{{ route('admin.dashboard', ['rentang' => $hari]) }}"
                               class="btn btn-sm {{ $rentang === $hari ? 'btn-primary' : 'btn-neutral' }}">{{ $hari }} hari</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="vstack gap-3 gap-xl-6">
            {{-- Peringatan backup --}}
            @if ($backup['perlu_backup'])
                <div class="alert alert-warning d-flex flex-wrap align-items-center gap-3 mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div class="flex-fill">
                        @if ($backup['berhasil_terakhir'])
                            Backup terakhir dibuat <b>{{ $backup['berhasil_terakhir']->created_at->diffForHumans() }}</b>.
                            Disarankan membuat backup minimal setiap {{ $batasHariBackup }} hari.
                        @else
                            Belum pernah ada backup yang berhasil. Segera buat backup untuk mengamankan data.
                        @endif
                    </div>
                    <a href="{{ route('admin.backup.index') }}" class="btn btn-sm btn-warning">Buka Backup</a>
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="row row-cols-2 row-cols-lg-3 row-cols-xl-5 g-3 g-xl-6">
                <div class="col">
                    <div class="card h-100">
                        <div class="p-4">
                            <h6 class="text-limit text-muted mb-3">Hama</h6>
                            <span class="d-block h3 ls-tight fw-bold">{{ $count['hama'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="p-4">
                            <h6 class="text-limit text-muted mb-3">Gejala</h6>
                            <span class="d-block h3 ls-tight fw-bold">{{ $count['gejala'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="p-4">
                            <h6 class="text-limit text-muted mb-3">Solusi</h6>
                            <span class="d-block h3 ls-tight fw-bold">{{ $count['solusi'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="p-4">
                            <h6 class="text-limit text-muted mb-3">Users</h6>
                            <span class="d-block h3 ls-tight fw-bold">{{ $count['user'] }}</span>
                            <div class="text-xs mt-2">
                                <span class="text-muted">+{{ $count['user_baru'] }} baru ·</span>
                                <x-perubahan :nilai="$count['user_baru_perubahan']"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="p-4">
                            <h6 class="text-limit text-muted mb-3">Diagnosa</h6>
                            <span class="d-block h3 ls-tight fw-bold">{{ $count['diagnosa'] }}</span>
                            <div class="text-xs mt-2">
                                <span class="text-muted">{{ $count['diagnosa_periode'] }} dalam {{ $rentang }} hari ·</span>
                                <x-perubahan :nilai="$count['diagnosa_perubahan']"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-xs text-muted mb-0">
                Statistik diagnosa hanya menghitung diagnosa oleh user (diagnosa uji coba admin tidak dihitung).
                Perbandingan dengan {{ $rentang }} hari sebelumnya.
            </p>

            {{-- Grafik + indikator --}}
            <div class="row g-3 g-xl-6">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-body pb-0">
                            <h5>Grafik Diagnosa {{ $rentang }} Hari Terakhir</h5>
                            <div class="mx-n4">
                                <div id="chart-diagnosa" data-height="360"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-body vstack gap-5">
                            <div>
                                <h6 class="text-muted mb-2">Rata-rata Tingkat Keyakinan</h6>
                                @if ($rataKeyakinan !== null)
                                    @php($label = \App\Models\Diagnosa::labelKeyakinan($rataKeyakinan))
                                    <span class="h3 fw-bold">{{ $rataKeyakinan }}%</span>
                                    <span class="badge bg-{{ $label['warna'] }} ms-2">{{ $label['label'] }}</span>
                                @else
                                    <span class="text-muted text-sm">Belum ada data</span>
                                @endif
                            </div>

                            <div>
                                <h6 class="text-muted mb-2">Tidak Teridentifikasi</h6>
                                <span class="h3 fw-bold">{{ $tidakTeridentifikasi['persen'] }}%</span>
                                <span class="text-sm text-muted ms-1">({{ $tidakTeridentifikasi['jumlah'] }} diagnosa)</span>
                                <p class="text-xs text-muted mt-2 mb-0">
                                    Gejala yang dipilih user tidak cocok dengan hama mana pun. Angka yang tinggi
                                    menandakan basis pengetahuan perlu dilengkapi.
                                </p>
                            </div>

                            <div>
                                <h6 class="text-muted mb-2">Backup Terakhir</h6>
                                @if ($backup['terakhir'])
                                    @php($b = $backup['terakhir'])
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-{{ match ($b->status) { 'berhasil' => 'success', 'gagal' => 'danger', 'diproses' => 'info', default => 'secondary' } }}">
                                            {{ ucfirst($b->status) }}
                                        </span>
                                        <span class="text-sm">{{ $b->created_at->translatedFormat('d M Y H:i') }}</span>
                                    </div>
                                @else
                                    <span class="text-muted text-sm">Belum pernah backup</span>
                                @endif
                                <a href="{{ route('admin.backup.index') }}" class="d-inline-block text-xs mt-2">Kelola backup →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Distribusi hama + gejala teratas --}}
            <div class="row g-3 g-xl-6">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="mb-1">Distribusi Hasil Diagnosa</h5>
                            <p class="text-xs text-muted mb-5">Hama yang paling sering terdeteksi dalam {{ $rentang }} hari terakhir</p>

                            <div class="vstack gap-4">
                                @forelse ($distribusiHama['data'] as $item)
                                    <div>
                                        <div class="d-flex justify-content-between text-sm mb-1">
                                            <span class="fw-semibold text-heading">
                                                @if ($item['kode'])
                                                    <span class="text-muted">{{ $item['kode'] }}</span>
                                                @endif
                                                {{ $item['nama'] }}
                                            </span>
                                            <span class="text-muted">{{ $item['jumlah'] }} ({{ $item['persen'] }}%)</span>
                                        </div>
                                        <div class="progress progress-tipis">
                                            <div class="progress-bar {{ $item['kode'] ? 'bg-primary' : 'bg-secondary' }}"
                                                 role="progressbar" style="width: {{ $item['persen'] }}%"
                                                 aria-valuenow="{{ $item['persen'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-muted mb-0">Belum ada diagnosa dalam {{ $rentang }} hari terakhir.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="mb-1">Gejala Paling Sering Dipilih</h5>
                            <p class="text-xs text-muted mb-5">5 gejala teratas dalam {{ $rentang }} hari terakhir</p>

                            @php($maksGejala = collect($gejalaTeratas)->max('jumlah') ?: 1)
                            <div class="vstack gap-4">
                                @forelse ($gejalaTeratas as $item)
                                    <div>
                                        <div class="d-flex justify-content-between gap-3 text-sm mb-1">
                                            <a href="{{ route('admin.gejala.show', $item['gejala']) }}" class="fw-semibold text-heading">
                                                <span class="text-muted">{{ $item['gejala']->kode }}</span>
                                                {{ $item['gejala']->nama }}
                                            </a>
                                            <span class="text-muted text-nowrap">{{ $item['jumlah'] }}×</span>
                                        </div>
                                        <div class="progress progress-tipis">
                                            <div class="progress-bar bg-info" role="progressbar"
                                                 style="width: {{ round($item['jumlah'] / $maksGejala * 100) }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-muted mb-0">Belum ada diagnosa dalam {{ $rentang }} hari terakhir.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kesehatan basis pengetahuan --}}
            @php($jumlahMasalah = collect($kesehatan)->sum(fn ($item) => $item['data']->count()))
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
                        <div>
                            <h5 class="mb-1">Kesehatan Basis Pengetahuan</h5>
                            <p class="text-xs text-muted mb-0">Data yang belum lengkap dapat menurunkan akurasi diagnosa. Klik untuk memperbaiki.</p>
                        </div>
                        @if ($jumlahMasalah === 0)
                            <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Semua lengkap</span>
                        @else
                            <span class="badge bg-warning"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ $jumlahMasalah }} perlu diperiksa</span>
                        @endif
                    </div>

                    <div class="row g-5">
                        @foreach ($kesehatan as $cek)
                            <div class="col-md-6">
                                <div class="d-flex gap-3">
                                    @if ($cek['data']->isEmpty())
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                    @else
                                        <i class="bi bi-exclamation-circle-fill text-warning"></i>
                                    @endif
                                    <div class="flex-fill">
                                        <div class="text-sm fw-semibold text-heading">
                                            {{ $cek['judul'] }}
                                            <span class="text-muted fw-normal">({{ $cek['data']->count() }})</span>
                                        </div>
                                        <div class="text-xs text-muted mb-2">{{ $cek['keterangan'] }}</div>
                                        @if ($cek['data']->isNotEmpty())
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($cek['data'] as $item)
                                                    <a href="{{ $cek['link']($item) }}" class="chip-link" title="{{ $item->nama }}">
                                                        <b>{{ $item->kode }}</b> {{ \Illuminate\Support\Str::limit($item->nama, 30) }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Diagnosa terbaru --}}
            <div class="card">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5>Diagnosa Terbaru</h5>
                        <a href="{{ route('admin.diagnosa.index') }}" class="text-xs">Lihat semua →</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($diagnosaTerbaru as $item)
                            <div class="list-group-item d-flex justify-content-between align-items-center gap-6">
                                <a href="{{ route('admin.diagnosa.show', $item) }}">
                                    <div class="d-flex justify-content-start gap-3">
                                        <div
                                            class="icon icon-shape rounded-circle icon-sm flex-none w-rem-10 h-rem-10 text-sm bg-primary bg-opacity-25 text-primary">
                                            @if($item->hama?->foto)
                                                <img src="{{ asset($item->hama?->foto) }}" alt="">
                                            @else
                                                <i class="bi bi-bug-fill"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="d-block text-heading text-sm fw-semibold">{{ $item->nama_hama }}</span>
                                            <span class="d-none d-sm-block text-muted text-xs">
                                                {{ $item->user?->name }} · {{ $item->created_at->translatedFormat('d M Y H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                @if ($item->id_hama)
                                    <span class="badge bg-{{ $item->keyakinan['warna'] }}">{{ $item->persentase }}% · {{ $item->keyakinan['label'] }}</span>
                                @endif
                            </div>
                        @empty
                            <div class="list-group-item text-center">
                                Tidak ada data
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('custom_js')
    <script>
        // Dipakai grafik #chart-diagnosa di assets/themes/satoshi/js/main.js
        const dataDiagnosa = [
            @foreach($grafik as $item)
                { x: '{{ $item['tanggal'] }}', y: {{ $item['jumlah'] }} },
            @endforeach
        ];
    </script>
@endpush
