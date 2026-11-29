<?php

namespace App\Models;

use App\Services\DiagnosaService;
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
