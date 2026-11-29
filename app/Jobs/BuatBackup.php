<?php

namespace App\Jobs;

use App\Models\Backup;
use App\Services\DatabaseDumpService;
use FilesystemIterator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Phar;
use PharData;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;

/**
 * Membuat file backup .tar.gz berisi:
 * - database.sql          : dump seluruh database
 * - storage/...           : seluruh file upload (storage/app/public)
 *
 * Dijalankan di antrian (queue) supaya request admin tidak timeout.
 */
class BuatBackup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Backup tidak diulang otomatis jika gagal; admin bisa membuat backup baru.
     */
    public int $tries = 1;

    /**
     * Batas waktu proses (detik). Harus lebih kecil dari "retry_after" di config/queue.php.
     */
    public int $timeout = 3600;

    public function __construct(public Backup $backup)
    {
    }

    public function handle(DatabaseDumpService $dumpService): void
    {
        $this->backup->update([
            'status' => Backup::STATUS_DIPROSES,
            'mulai_pada' => now(),
            'pesan_error' => null,
        ]);

        $disk = Storage::disk('local');
        $disk->makeDirectory(Backup::FOLDER);

        $namaFile = 'backup-'.now()->format('Y-m-d_His').'-'.$this->backup->id.'.tar.gz';
        $pathGz = $disk->path(Backup::FOLDER.'/'.$namaFile);
        $pathTar = substr($pathGz, 0, -3);
        $folderSementara = $this->folderSementara();

        try {
            File::ensureDirectoryExists($folderSementara);

            // 1. Dump database
            $pathSql = $folderSementara.'/database.sql';
            $dumpService->dump($pathSql);

            // 2. Kemas database + file upload ke .tar
            $arsip = new PharData($pathTar);
            $arsip->addFile($pathSql, 'database.sql');
            $this->tambahFolder($arsip, storage_path('app/public'), 'storage');

            // 3. Kompres .tar menjadi .tar.gz
            $arsip->compress(Phar::GZ);
            unset($arsip);
            File::delete($pathTar);

            $this->backup->update([
                'status' => Backup::STATUS_BERHASIL,
                'nama_file' => $namaFile,
                'path' => Backup::FOLDER.'/'.$namaFile,
                'ukuran' => filesize($pathGz),
                'selesai_pada' => now(),
            ]);
        } catch (Throwable $e) {
            File::delete([$pathTar, $pathGz]);

            throw $e;
        } finally {
            File::deleteDirectory($folderSementara);
        }
    }

    /**
     * Dipanggil Laravel jika job gagal (error / timeout)
     */
    public function failed(?Throwable $e): void
    {
        $this->backup->update([
            'status' => Backup::STATUS_GAGAL,
            'pesan_error' => $e?->getMessage() ?? 'Proses backup gagal.',
            'selesai_pada' => now(),
        ]);

        File::deleteDirectory($this->folderSementara());
    }

    private function folderSementara(): string
    {
        return Storage::disk('local')->path(Backup::FOLDER.'/tmp-'.$this->backup->id);
    }

    /**
     * Tambahkan seluruh isi folder ke arsip dengan awalan path tertentu
     */
    private function tambahFolder(PharData $arsip, string $folder, string $awalan): void
    {
        if (! is_dir($folder)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile() || $file->getFilename() === '.gitignore') {
                continue;
            }

            $relatif = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($folder))), '/');
            $arsip->addFile($file->getPathname(), $awalan.'/'.$relatif);
        }
    }
}
