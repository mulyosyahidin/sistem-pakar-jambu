<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BuatBackup;
use App\Models\Backup;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    /**
     * Riwayat backup
     */
    public function index()
    {
        $data = Backup::with('user')->latest()->paginate(10);
        $adaYangBerjalan = Backup::whereIn('status', [Backup::STATUS_MENUNGGU, Backup::STATUS_DIPROSES])->exists();

        return view('admin.backup.index', compact('data', 'adaYangBerjalan'));
    }

    /**
     * Masukkan backup baru ke antrian (diproses di latar belakang)
     */
    public function store()
    {
        $adaYangBerjalan = Backup::whereIn('status', [Backup::STATUS_MENUNGGU, Backup::STATUS_DIPROSES])->exists();

        if ($adaYangBerjalan) {
            return redirect()
                ->route('admin.backup.index')
                ->with('error', 'Masih ada backup yang sedang diproses. Tunggu sampai selesai.');
        }

        $backup = Backup::create([
            'user_id' => auth()->id(),
            'status' => Backup::STATUS_MENUNGGU,
        ]);

        BuatBackup::dispatch($backup);

        return redirect()
            ->route('admin.backup.index')
            ->withSuccess('Backup dimasukkan ke antrian dan akan diproses di latar belakang.');
    }

    /**
     * Download file backup
     */
    public function download(Backup $backup)
    {
        abort_if(
            $backup->status !== Backup::STATUS_BERHASIL || ! $backup->path || ! Storage::disk('local')->exists($backup->path),
            404
        );

        return Storage::disk('local')->download($backup->path, $backup->nama_file);
    }

    /**
     * Hapus record & file backup
     */
    public function destroy(Backup $backup)
    {
        if ($backup->status === Backup::STATUS_DIPROSES) {
            return redirect()
                ->route('admin.backup.index')
                ->with('error', 'Backup yang sedang diproses tidak dapat dihapus.');
        }

        if ($backup->path) {
            Storage::disk('local')->delete($backup->path);
        }

        $backup->delete();

        return redirect()
            ->route('admin.backup.index')
            ->withSuccess('Berhasil menghapus backup');
    }
}
