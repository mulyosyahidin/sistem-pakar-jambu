<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use App\Models\Gejala;
use App\Services\DiagnosaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosaController extends Controller
{
    public function index()
    {
        $data = Diagnosa::with('hama')->where('user_id', auth()->id())->latest()->paginate(10);

        return view('user.diagnosa.index', compact('data'));
    }

    public function create()
    {
        $gejala = Gejala::with('kategori')->urutKode()->get();

        $gejala = $gejala->groupBy('id_kategori')->map(function ($item, $key) {
            if ($key == null) {
                $key = 'Lainnya';
            } else {
                $key = $item->first()->kategori->nama;
            }

            return [
                'kategori' => $key,
                'data' => $item,
            ];
        })->sortByDesc(function ($item) {
            return $item['kategori'] === 'Lainnya' ? PHP_INT_MAX : $item['kategori'];
        });

        return view('user.diagnosa.create', compact('gejala'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_gejala' => 'required|array',
            'id_gejala.*' => 'required|exists:gejala,id',
        ]);

        $diagnosa = DB::transaction(function () use ($request) {
            $diagnosa = Diagnosa::create([
                'user_id' => auth()->id(),
            ]);
            $diagnosa->gejala()->attach($request->id_gejala);

            // Hama dengan persentase > 0, sudah urut dari yang tertinggi
            $hasilHama = (new DiagnosaService($diagnosa))->hamaDenganPersentase();
            $hamaTertinggi = $hasilHama[0] ?? null;

            $diagnosa->update([
                'id_hama' => $hamaTertinggi['hama']->id ?? null,
                'persentase' => $hamaTertinggi['persentase'] ?? 0,
                // Snapshot hasil, supaya riwayat tidak berubah saat data pakar diubah
                'hasil' => collect($hasilHama)->map(fn ($item) => [
                    'id_hama' => $item['hama']->id,
                    'kode' => $item['hama']->kode,
                    'nama' => $item['hama']->nama,
                    'persentase' => $item['persentase'],
                ])->all(),
            ]);

            return $diagnosa;
        });

        return redirect()
            ->route('user.diagnosa.show', $diagnosa->id)
            ->withSuccess('Berhasil melakukan diagnosa');
    }

    public function show(Diagnosa $diagnosa)
    {
        $this->pastikanMilikUser($diagnosa);

        $diagnosa->load('gejala', 'hama');
        $hasilHama = $diagnosa->hasilHama();

        return view('user.diagnosa.show', compact('diagnosa', 'hasilHama'));
    }

    public function destroy(Diagnosa $diagnosa)
    {
        $this->pastikanMilikUser($diagnosa);

        $diagnosa->delete();

        return redirect()
            ->route('user.diagnosa.index')
            ->withSuccess('Berhasil menghapus diagnosa');
    }

    /**
     * User hanya boleh mengakses diagnosa miliknya sendiri
     */
    private function pastikanMilikUser(Diagnosa $diagnosa): void
    {
        abort_if((int) $diagnosa->user_id !== (int) auth()->id(), 404);
    }
}
