<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Kode berawalan huruf + nomor urut, contoh: G01, H05.
 *
 * Model yang memakai trait ini wajib mendefinisikan konstanta KODE_PREFIX.
 */
trait HasKode
{
    /**
     * Urutkan berdasarkan kode secara natural (G2 sebelum G10, G99 sebelum G100)
     */
    public function scopeUrutKode(Builder $query): Builder
    {
        return $query->orderByRaw('LENGTH(kode), kode');
    }

    /**
     * Nomor berikutnya: nomor terbesar yang sudah ada + 1
     */
    public static function nomorBerikutnya(): int
    {
        $nomorTerakhir = static::query()
            ->pluck('kode')
            ->map(fn ($kode) => static::nomorDariKode($kode))
            ->max();

        return ($nomorTerakhir ?? 0) + 1;
    }

    /**
     * Susun kode dari nomor, contoh: 5 => G05
     */
    public static function formatKode(int $nomor): string
    {
        return static::KODE_PREFIX.static::formatNomor($nomor);
    }

    /**
     * Format nomor minimal 2 digit, contoh: 5 => 05
     */
    public static function formatNomor(int $nomor): string
    {
        return str_pad((string) $nomor, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Ambil nomor dari kode, contoh: G05 => 5
     */
    public static function nomorDariKode(?string $kode): ?int
    {
        if ($kode && preg_match('/^'.preg_quote(static::KODE_PREFIX, '/').'(\d+)$/i', $kode, $match)) {
            return (int) $match[1];
        }

        return null;
    }

    /**
     * Nomor (2 digit) dari kode model ini, untuk diisi di form edit
     */
    public function getNomorKodeAttribute(): string
    {
        $nomor = static::nomorDariKode($this->kode);

        return $nomor !== null ? static::formatNomor($nomor) : '';
    }
}
