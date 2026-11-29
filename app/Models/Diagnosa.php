<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Services\DiagnosaService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Diagnosa extends Model
{
    use HasFactory;

    /**
     * Tabel yang digunakan model
     *
     * @var string
     */
    protected $table = 'diagnosa';

    /**
     * Kolom tabel
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'id_hama',
        'persentase',
        'hasil',
    ];

    protected $casts = [
        'hasil' => 'array',
    ];

    /**
     * Hanya diagnosa yang dibuat oleh akun dengan role user (diagnosa uji coba admin tidak dihitung)
     */
    public function scopeOlehUser(Builder $query): Builder
    {
        return $query->whereHas('user', fn ($q) => $q->where('role', UserRole::USER->value));
    }

    /**
     * Diagnosa yang tidak menemukan hama sama sekali (gejala tidak cocok dengan hama mana pun).
     * Diagnosa yang hamanya sudah dihapus tidak termasuk, karena snapshot hasilnya tidak kosong.
     */
    public function scopeTidakTeridentifikasi(Builder $query): Builder
    {
        return $query->whereNull('id_hama')->whereJsonLength('hasil', 0);
    }

    /**
     * Label tingkat keyakinan dari persentase, supaya mudah dipahami user awam
     *
     * @return array{label: string, warna: string}
     */
    public static function labelKeyakinan(float|string|null $persentase): array
    {
        $persentase = (float) $persentase;

        return match (true) {
            $persentase >= 80 => ['label' => 'Tinggi', 'warna' => 'success'],
            $persentase >= 50 => ['label' => 'Sedang', 'warna' => 'warning'],
            $persentase > 0 => ['label' => 'Rendah', 'warna' => 'danger'],
            default => ['label' => 'Tidak ada', 'warna' => 'secondary'],
        };
    }

    /**
     * Label keyakinan untuk hasil utama diagnosa ini
     *
     * @return array{label: string, warna: string}
     */
    public function getKeyakinanAttribute(): array
    {
        return static::labelKeyakinan($this->persentase);
    }

    /**
     * Nama hama hasil diagnosa.
     *
     * Jika hama sudah dihapus, gunakan nama dari snapshot hasil.
     * Jika tidak ada hama yang teridentifikasi, tampilkan keterangan.
     */
    public function getNamaHamaAttribute(): string
    {
        return $this->hama?->nama
            ?? ($this->hasil[0]['nama'] ?? null)
            ?? 'Tidak teridentifikasi';
    }

    /**
     * Daftar hama hasil diagnosa beserta persentasenya.
     *
     * Diambil dari snapshot yang disimpan saat diagnosa dibuat. Diagnosa lama yang belum
     * memiliki snapshot dihitung ulang dengan data saat ini.
     *
     * @return array<int, array{hama: ?Hama, nama: string, persentase: string}>
     */
    public function hasilHama(): array
    {
        if ($this->hasil === null) {
            return collect((new DiagnosaService($this))->hamaDenganPersentase())
                ->map(fn ($item) => [
                    'hama' => $item['hama'],
                    'nama' => $item['hama']->nama,
                    'persentase' => $item['persentase'],
                ])
                ->all();
        }

        $dataHama = Hama::with('solusi')
            ->whereIn('id', array_column($this->hasil, 'id_hama'))
            ->get()
            ->keyBy('id');

        return collect($this->hasil)
            ->map(fn ($item) => [
                'hama' => $dataHama->get($item['id_hama']),
                'nama' => $item['nama'],
                'persentase' => $item['persentase'],
            ])
            ->all();
    }

    /**
     * Relasi many-to-many ke model Gejala
     */
    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'gejala_diagnosa', 'id_diagnosa', 'id_gejala');
    }

    /**
     * User yang memiliki diagnosa
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hama yang dihasilkan dari diagnosa
     */
    public function hama(): BelongsTo
    {
        return $this->belongsTo(Hama::class, 'id_hama');
    }
}
