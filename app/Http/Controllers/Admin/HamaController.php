<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ValidatesKode;
use App\Http\Controllers\Controller;
use App\Models\Hama;
use App\Services\FileService;
use Illuminate\Http\Request;

class HamaController extends Controller
{
    use ValidatesKode;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Hama::withCount('solusi')->orderByRaw('LENGTH(kode), kode')->get();

        return view('admin.hama.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nomorBerikutnya = Hama::formatNomor(Hama::nomorBerikutnya());

        return view('admin.hama.create', compact('nomorBerikutnya'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->susunKode($request, Hama::class);

        $request->validate([
            ...$this->aturanKode(Hama::class),
            'nama' => 'required|string|unique:hama,nama',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ], $this->pesanKode(Hama::class, 'hama'));

        $hama = Hama::create($request->all());

        $file = FileService::upload('foto');

        if ($file) {
            $hama->update([
                'foto' => $file['file_path'],
            ]);
        }

        return redirect()
            ->route('admin.hama.index')
            ->withSuccess('Berhasil menambah data hama baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hama $hama)
    {
        $hama->loadCount('solusi');

        return view('admin.hama.show', compact('hama'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hama $hama)
    {
        return view('admin.hama.edit', compact('hama'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hama $hama)
    {
        $this->susunKode($request, Hama::class);

        $request->validate([
            ...$this->aturanKode(Hama::class, $hama),
            'nama' => 'required|string|unique:hama,nama,'.$hama->id,
            'foto' => 'nullable|image|max:2048',
        ], $this->pesanKode(Hama::class, 'hama'));

        $hama->update($request->all());

        $file = FileService::upload('foto');

        if ($file) {
            if ($hama->foto) {
                FileService::delete($hama->foto);
            }

            $hama->update([
                'foto' => $file['file_path'],
            ]);
        }

        return redirect()
            ->route('admin.hama.show', $hama)
            ->withSuccess('Berhasil memperbarui data hama');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hama $hama)
    {
        FileService::delete($hama->foto);

        $hama->delete();

        return redirect()
            ->route('admin.hama.index')
            ->withSuccess('Berhasil menghapus data hama');
    }
}
