<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\Kategori_gejala;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GejalaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Gejala::with('kategori')->orderBy('kode')->get();

        return view('admin.gejala.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori_gejala::orderBy('nama')->get();
        $nomorBerikutnya = Gejala::formatNomor(Gejala::nomorBerikutnya());

        return view('admin.gejala.create', compact('kategori', 'nomorBerikutnya'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->susunKode($request);

        $request->validate([
            ...$this->aturanKode(),
            'nama' => 'required|string|unique:gejala,nama',
            'bobot' => 'nullable|numeric',
            'id_kategori' => 'nullable|exists:kategori_gejala,id',
            'media_type' => 'nullable|in:image,video',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], $this->pesanKode(), $this->atributKode());

        $gejala = Gejala::create($request->all());

        if ($gejala->media_type == 'image') {
            $file = FileService::upload('media_file');

            $gejala->update([
                'media_url' => $file['file_path'],
            ]);
        }

        return redirect()
            ->route('admin.gejala.index')
            ->withSuccess('Berhasil menambah data gejala baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gejala $gejala)
    {
        return view('admin.gejala.show', compact('gejala'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gejala $gejala)
    {
        $kategori = Kategori_gejala::orderBy('nama')->get();
        $nomor = Gejala::nomorDariKode($gejala->kode);
        $nomorSaatIni = $nomor !== null ? Gejala::formatNomor($nomor) : '';

        return view('admin.gejala.edit', compact('gejala', 'kategori', 'nomorSaatIni'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gejala $gejala)
    {
        $this->susunKode($request);

        $request->validate([
            ...$this->aturanKode($gejala),
            'nama' => 'required|string|unique:gejala,nama,'.$gejala->id,
            'bobot' => 'nullable|numeric',
            'id_kategori' => 'nullable|exists:kategori_gejala,id',
            'media_type' => 'nullable|in:image,video',
            'media_url' => 'nullable|url',
            'media_file' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], $this->pesanKode(), $this->atributKode());

        $tipeMedia = $request->media_type;

        $gejala->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'bobot' => $request->bobot,
            'id_kategori' => $request->id_kategori,
            'media_type' => $request->media_type,
        ]);

        if ($gejala->media_type == 'video') {
            if ($tipeMedia == 'image') {
                FileService::delete($gejala->media_url);
            }

            $gejala->update([
                'media_url' => $request->media_url,
            ]);
        }

        if ($request->media_type == 'image') {
            $file = FileService::upload('media_file');

            if ($file) {
                if ($tipeMedia == 'image') {
                    FileService::delete($gejala->media_url);
                }

                $gejala->update([
                    'media_url' => $file['file_path'],
                ]);
            }
        }

        return redirect()
            ->route('admin.gejala.show', $gejala)
            ->withSuccess('Berhasil memperbarui data gejala');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gejala $gejala)
    {
        if ($gejala->media_type == 'image') {
            FileService::delete($gejala->media_url);
        }

        $gejala->delete();

        return redirect()
            ->route('admin.gejala.index')
            ->withSuccess('Berhasil menghapus data gejala');
    }

    /**
     * Susun kode gejala dari input nomor (awalan "G" + nomor 2 digit)
     */
    private function susunKode(Request $request): void
    {
        $nomor = trim((string) $request->input('nomor'));

        $request->merge([
            'nomor' => $nomor,
            'kode' => ctype_digit($nomor) ? Gejala::formatKode((int) $nomor) : null,
        ]);
    }

    /**
     * Aturan validasi nomor & kode gejala
     */
    private function aturanKode(?Gejala $gejala = null): array
    {
        return [
            'nomor' => ['bail', 'required', 'numeric', 'digits_between:1,3', 'min:1'],
            'kode' => [
                'required',
                'string',
                'max:4',
                'regex:/^'.Gejala::KODE_PREFIX.'\d{2,3}$/',
                Rule::unique('gejala', 'kode')->ignore($gejala?->id),
            ],
        ];
    }

    private function pesanKode(): array
    {
        return [
            'nomor.required' => 'Nomor gejala wajib diisi.',
            'nomor.numeric' => 'Nomor gejala hanya boleh berisi angka.',
            'nomor.digits_between' => 'Nomor gejala harus berupa angka 1 sampai 3 digit.',
            'nomor.min' => 'Nomor gejala minimal 1.',
            'kode.required' => 'Kode gejala tidak valid.',
            'kode.regex' => 'Kode gejala harus diawali "'.Gejala::KODE_PREFIX.'" diikuti nomor, contoh: '.Gejala::formatKode(1).'.',
            'kode.max' => 'Kode gejala maksimal 4 karakter.',
            'kode.unique' => 'Kode :input sudah digunakan oleh gejala lain.',
        ];
    }

    private function atributKode(): array
    {
        return ['nomor' => 'nomor gejala', 'kode' => 'kode gejala'];
    }
}
