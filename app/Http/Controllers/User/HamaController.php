<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Hama;

/**
 * Katalog "Kenali Hama": informasi hama, gejala, dan solusi penanganan untuk edukasi user
 */
class HamaController extends Controller
{
    public function index()
    {
        $data = Hama::withCount(['gejala', 'solusi'])->urutKode()->paginate(12);

        return view('user.hama.index', compact('data'));
    }

    public function show(Hama $hama)
    {
        $hama->load([
            'gejala' => fn ($query) => $query->urutKode(),
            'solusi' => fn ($query) => $query->urutKode(),
        ]);

        return view('user.hama.show', compact('hama'));
    }
}
