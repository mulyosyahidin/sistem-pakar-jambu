<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ValidatesKode;
use App\Http\Controllers\Controller;
use App\Models\Solusi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SolusiController extends Controller
{
    use ValidatesKode;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Solusi::orderByRaw('LENGTH(kode), kode')->get();

        return view('admin.solusi.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $nomorBerikutnya = Solusi::formatNomor(Solusi::nomorBerikutnya());

        return view('admin.solusi.create', compact('nomorBerikutnya'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $this->susunKode($request, Solusi::class);

        $request->validate([
            ...$this->aturanKode(Solusi::class),
            'solusi' => 'required|string',
        ], $this->pesanKode(Solusi::class, 'solusi'));

        Solusi::create($request->all());

        return redirect()
            ->route('admin.solusi.index')
            ->withSuccess('Berhasil menambah data solusi baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(Solusi $solusi)
    {
        return view('admin.solusi.show', compact('solusi'));
    }

    /**
     * Edit the specified resource.
     *
     * @return Response
     */
    public function edit(Solusi $solusi)
    {
        return view('admin.solusi.edit', compact('solusi'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Solusi $solusi)
    {
        $this->susunKode($request, Solusi::class);

        $request->validate([
            ...$this->aturanKode(Solusi::class, $solusi),
            'solusi' => 'required|string',
        ], $this->pesanKode(Solusi::class, 'solusi'));

        $solusi->update($request->all());

        return redirect()
            ->route('admin.solusi.show', $solusi)
            ->withSuccess('Berhasil memperbarui data solusi');
    }

    /**
     * Delete the specified resource in storage.
     *
     * @return Response
     */
    public function destroy(Solusi $solusi)
    {
        $solusi->delete();

        return redirect()
            ->route('admin.solusi.index')
            ->withSuccess('Berhasil menghapus data solusi');
    }
}
