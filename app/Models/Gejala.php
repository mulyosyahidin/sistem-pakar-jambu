<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    use HasFactory;

    /**
     * Tabel yang digunakan model
     *
     * @var string
     */
    protected $table = 'gejala';

    /**
     * Tabel tidak memiliki kolom waktu (created_at dan updated_at)
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Kolom tabel
     *
     * @var array
     */
    protected $fillable = [
        'id_kategori',
        'kode',
        'nama',
        'bobot',
        'deskripsi',
        'media_type',
        'media_url',
    ];

    protected $casts = [
        'bobot' => 'float',
    ];

    /**
     * Awalan kode gejala, contoh: G01
     */
    public const KODE_PREFIX = 'G';

    /**
     * Nomor gejala berikutnya: nomor terbesar yang sudah ada + 1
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
     * Susun kode gejala dari nomor, contoh: 5 => G05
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
     * Ambil nomor dari kode gejala, contoh: G05 => 5
     */
    public static function nomorDariKode(?string $kode): ?int
    {
        if ($kode && preg_match('/^'.static::KODE_PREFIX.'(\d+)$/i', $kode, $match)) {
            return (int) $match[1];
        }

        return null;
    }

    /**
     * Relasi many-to-many dengan tabel hama
     */
    public function hama(): BelongsToMany
    {
        return $this->belongsToMany(Hama::class, 'basis_pengetahuan', 'id_gejala', 'id_hama');
    }

    /**
     * Relasi many-to-one dengan tabel kategori_gejala
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori_gejala::class, 'id_kategori');
    }
}
