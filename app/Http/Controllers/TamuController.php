<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index()
    {
        $data = Tamu::latest()->get();

        return view('tamu.index', compact('data'));
    }

    public function create()
    {
        return view('tamu.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'nama_pengunjung' => 'required',
            'instansi_asal' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan_kunjungan' => 'required',
            'nomor_kontak' => 'required',

        ]);

        Tamu::create($request->all());

        return redirect()
            ->route('tamu.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Tamu $tamu)
    {
        return view('tamu.edit', compact('tamu'));
    }

    public function update(Request $request, Tamu $tamu)
    {
        $request->validate([

            'nama_pengunjung' => 'required',
            'instansi_asal' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan_kunjungan' => 'required',
            'nomor_kontak' => 'required',

        ]);

        $tamu->update($request->all());

        return redirect()
            ->route('tamu.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Tamu $tamu)
    {
        $tamu->delete();

        return redirect()
            ->route('tamu.index')
            ->with('success', 'Data berhasil dihapus');
    }
}