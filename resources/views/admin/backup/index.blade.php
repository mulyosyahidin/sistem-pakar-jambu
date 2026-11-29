@extends('layouts.satoshi')
@section('title', 'Backup')

@section('content')
    <main class="container-fluid p-0">
        <div class="px-6 px-lg-7 pt-8 border-bottom pb-5">
            <div class="d-flex align-items-center">
                <h1>Backup</h1>

                <div class="hstack gap-2 ms-auto">
                    <form action="{{ route('admin.backup.store') }}" method="POST" id="backup-form">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary" @disabled($adaYangBerjalan)>
                            <i class="bi bi-database-fill-down me-2"></i> Buat Backup
                        </button>
                    </form>
                </div>
            </div>
            <p class="text-sm text-muted mt-3 mb-0">
                Backup berisi database dan seluruh file yang diupload, dikemas dalam satu file <code>.tar.gz</code>.
                Proses berjalan di latar belakang; halaman ini diperbarui otomatis selama backup diproses.
            </p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped table-sm table-nowrap">
                <thead>
                <tr>
                    <th scope="col">
                        <div class="d-flex align-items-center gap-2 ps-1">
                            <span>#</span>
                        </div>
                    </th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Status</th>
                    <th scope="col">File</th>
                    <th scope="col">Ukuran</th>
                    <th scope="col">Durasi</th>
                    <th scope="col">Oleh</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3 ps-1">
                                <div><span class="d-block text-heading fw-bold">{{ $data->firstItem() + $loop->index }}</span></div>
                            </div>
                        </td>
                        <td class="text-xs">{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="text-xs">
                            @switch($item->status)
                                @case(\App\Models\Backup::STATUS_MENUNGGU)
                                    <span class="badge bg-secondary">Menunggu</span>
                                    @break
                                @case(\App\Models\Backup::STATUS_DIPROSES)
                                    <span class="badge bg-info">
                                        <span class="spinner-border spinner-border-sm me-1" style="width: .7rem; height: .7rem;"></span>
                                        Diproses
                                    </span>
                                    @break
                                @case(\App\Models\Backup::STATUS_BERHASIL)
                                    <span class="badge bg-success">Berhasil</span>
                                    @break
                                @default
                                    <span class="badge bg-danger" title="{{ $item->pesan_error }}">Gagal</span>
                                    @if ($item->pesan_error)
                                        <div class="text-danger mt-1 text-wrap" style="max-width: 280px;">{{ \Illuminate\Support\Str::limit($item->pesan_error, 120) }}</div>
                                    @endif
                            @endswitch
                        </td>
                        <td class="text-xs">{{ $item->nama_file ?? '-' }}</td>
                        <td class="text-xs">{{ $item->ukuran_format }}</td>
                        <td class="text-xs">{{ $item->durasi }}</td>
                        <td class="text-xs">{{ $item->user?->name ?? '-' }}</td>
                        <td class="text-end">
                            @if ($item->status === \App\Models\Backup::STATUS_BERHASIL)
                                <a href="{{ route('admin.backup.download', $item) }}"
                                   class="btn btn-xs btn-success text-white" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                            @endif

                            @if ($item->status !== \App\Models\Backup::STATUS_DIPROSES)
                                <a href="#" data-id="{{ $item->id }}" class="btn btn-xs btn-danger text-white btn-delete"
                                   title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada backup</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $data->links() }}
    </main>
@endsection

@section('custom_html')
    <form action="#" method="POST" id="delete-form">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('custom_js')
    <script>
        // Cegah klik ganda pada tombol backup
        document.querySelector('#backup-form').addEventListener('submit', function () {
            this.querySelector('button[type="submit"]').disabled = true;
        });

        let deleteBtns = document.querySelectorAll('.btn-delete');
        let deleteForm = document.querySelector('#delete-form');

        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                let url = '{{ route('admin.backup.destroy', ':id') }}'.replace(':id', this.dataset.id);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'File backup akan dihapus permanen dan tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteForm.setAttribute('action', url);
                        deleteForm.submit();
                    }
                });
            });
        });

        @if ($adaYangBerjalan)
            // Muat ulang halaman setiap 5 detik selama masih ada backup yang diproses
            setTimeout(() => window.location.reload(), 5000);
        @endif
    </script>
@endpush
