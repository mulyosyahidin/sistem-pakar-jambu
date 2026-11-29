<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Backup extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_BERHASIL = 'berhasil';

    public const STATUS_GAGAL = 'gagal';

    /**
     * Folder penyimpanan file backup di disk "local" (storage/app/backups, tidak bisa diakses publik)
     */
    public const FOLDER = 'backups';

    protected $table = 'backup';

    protected $fillable = [
        'user_id',
        'status',
        'nama_file',
        'path',
        'ukuran',
        'pesan_error',
        'mulai_pada',
        'selesai_pada',
    ];

    protected $casts = [
        'ukuran' => 'integer',
        'mulai_pada' => 'datetime',
        'selesai_pada' => 'datetime',
    ];

    /**
     * Admin yang membuat backup
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Backup masih di antrian atau sedang diproses
     */
    public function sedangBerjalan(): bool
    {
        return in_array($this->status, [self::STATUS_MENUNGGU, self::STATUS_DIPROSES], true);
    }

    /**
     * Ukuran file yang mudah dibaca, contoh: 1,5 MB
     */
    public function getUkuranFormatAttribute(): string
    {
        if ($this->ukuran === null) {
            return '-';
        }

        $satuan = ['B', 'KB', 'MB', 'GB'];
        $ukuran = (float) $this->ukuran;
        $i = 0;

        while ($ukuran >= 1024 && $i < count($satuan) - 1) {
            $ukuran /= 1024;
            $i++;
        }

        return number_format($ukuran, $i === 0 ? 0 : 1, ',', '.').' '.$satuan[$i];
    }

    /**
     * Lama proses backup, contoh: 12 detik
     */
    public function getDurasiAttribute(): string
    {
        if (! $this->mulai_pada || ! $this->selesai_pada) {
            return '-';
        }

        return $this->mulai_pada->diffForHumans($this->selesai_pada, true);
    }
}
