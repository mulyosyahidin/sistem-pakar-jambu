<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;

class BerandaController extends Controller
{
    public function index()
    {
        $count = [
            'user' => \App\Models\User::where('role', UserRole::USER->value)->count(),
            'diagnosa' => \App\Models\Diagnosa::olehUser()->count(),
            'hama' => \App\Models\Hama::count(),
            'gejala' => \App\Models\Gejala::count(),
        ];

        return view('public.beranda', compact('count'));
    }
}
