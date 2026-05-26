<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /** Tampil Data Kelas  */
    public function index()
    {
        $kelas = Kelas::all();   
        return view('tampil_kelas', compact('kelas'));
    }

    public function create()
    {
        return view('input_kelas');
    }

    /* PROSES SIMPAN DATA KELAS  */
    public function store(Request $request)
    {
        Kelas::create([
            'nama_kelas'=>$request->nama_kelas,
            'tahun_ajar'=>$request->tahun_ajar,
            'saldo_kelas'=>$request->saldo_kelas
        ]);

        return redirect('/lihat_kelas');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);   
        return view('ubah_kelas', compact('kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama_kelas'=>$request->nama_kelas,
            'tahun_ajar'=>$request->tahun_ajar,
            'saldo_kelas'=>$request->saldo_kelas
        ]);
        return redirect('/lihat_kelas');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect('/lihat_kelas');
    }
}
