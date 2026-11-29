<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Hama;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Hasil diagnosa terakhir beserta solusinya
        $diagnosaTerakhir = $user->diagnosa()->with('hama.solusi')->latest()->first();

        // Hama yang pernah terdeteksi + berapa kali (dihitung di database)
        $jumlahPerHama = $user->diagnosa()
            ->whereNotNull('id_hama')
            ->selectRaw('id_hama, COUNT(*) as jumlah')
            ->groupBy('id_hama')
            ->pluck('jumlah', 'id_hama');

        $dataHama = Hama::whereIn('id', $jumlahPerHama->keys())->get()->keyBy('id');

        $hamaTerdeteksi = $jumlahPerHama
            ->filter(fn ($jumlah, $idHama) => $dataHama->has($idHama))
            ->map(fn ($jumlah, $idHama) => ['hama' => $dataHama[$idHama], 'jumlah' => (int) $jumlah])
            ->sortByDesc('jumlah')
            ->values();

        $count = [
            'diagnosa' => $user->diagnosa()->count(),
            'hama' => $hamaTerdeteksi->count(),
        ];

        $diagnosaTerbaru = $user->diagnosa()->with('hama')->latest()->take(5)->get();

        return view('user.dashboard', compact('count', 'diagnosaTerakhir', 'hamaTerdeteksi', 'diagnosaTerbaru'));
    }
}
