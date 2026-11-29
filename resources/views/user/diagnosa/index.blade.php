@extends('layouts.satoshi')
@section('title', 'Hasil Diagnosa')

@section('content')
    <main class="container-fluid p-0">
        <div class="px-6 px-lg-7 pt-8 border-bottom pb-5">
            <div class="d-flex align-items-center">
                <h1>Hasil Diagnosa</h1>

                <div class="hstack gap-2 ms-auto">
                    <a href="{{ route('user.diagnosa.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-2"></i> Diagnosa Baru</a>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped table-sm table-nowrap" id="dt-data">
                <thead>
                <tr>
                    <th scope="col">
                        <div class="d-flex align-items-center gap-2 ps-1">
                            <span>#</span>
                        </div>
                    </th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Hama</th>
                    <th scope="col">Persentase</th>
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
                        <td class="text-xs">{{ $item->created_at->translatedFormat('l, d M Y H:i') }}</td>
                        <td>{{ $item->nama_hama }}</td>
                        <td>
                            {{ $item->persentase }}%
                            @if ($item->id_hama)
                                <span class="badge bg-{{ $item->keyakinan['warna'] }} ms-1">{{ $item->keyakinan['label'] }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('user.diagnosa.show', $item) }}" class="btn btn-xs btn-success text-white">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="#" data-id="{{ $item->id }}" class="btn btn-xs btn-danger text-white btn-delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data</td>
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
        let deleteBtns = document.querySelectorAll('.btn-delete');
        let deleteForm = document.querySelector('#delete-form');

        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                let id = this.dataset.id;
                let url = '{{ route('user.diagnosa.destroy', ':id') }}';
                url = url.replace(':id', id);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Data yang dihapus tidak dapat dikembalikan!',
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
    </script>
@endpush
