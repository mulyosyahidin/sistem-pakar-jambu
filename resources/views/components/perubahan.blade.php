@props(['nilai'])

{{-- Persentase perubahan dibanding periode sebelumnya --}}
@if ($nilai === null)
    <span class="text-muted">belum ada pembanding</span>
@elseif ($nilai > 0)
    <span class="text-success fw-semibold"><i class="bi bi-arrow-up-short"></i>{{ $nilai }}%</span>
@elseif ($nilai < 0)
    <span class="text-danger fw-semibold"><i class="bi bi-arrow-down-short"></i>{{ abs($nilai) }}%</span>
@else
    <span class="text-muted fw-semibold">0%</span>
@endif
