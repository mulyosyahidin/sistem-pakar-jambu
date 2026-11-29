<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use App\Services\DashboardAdminService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $rentang = (int) $request->query('rentang', 7);

        if (! in_array($rentang, DashboardAdminService::PILIHAN_RENTANG, true)) {
            $rentang = 7;
        }

        $statistik = new DashboardAdminService($rentang);

        return view('admin.dashboard', [
            'rentang' => $rentang,
            'pilihanRentang' => DashboardAdminService::PILIHAN_RENTANG,
            'count' => $statistik->ringkasan(),
            'grafik' => $statistik->grafikHarian(),
            'distribusiHama' => $statistik->distribusiHama(),
            'tidakTeridentifikasi' => $statistik->tidakTeridentifikasi(),
            'rataKeyakinan' => $statistik->rataKeyakinan(),
            'gejalaTeratas' => $statistik->gejalaTeratas(),
            'kesehatan' => $statistik->kesehatanBasisPengetahuan(),
            'backup' => $statistik->statusBackup(),
            'batasHariBackup' => DashboardAdminService::BATAS_HARI_BACKUP,
            'diagnosaTerbaru' => Diagnosa::olehUser()->with(['hama', 'user'])->latest()->take(5)->get(),
        ]);
    }
}
