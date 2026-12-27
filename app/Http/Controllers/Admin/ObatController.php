<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obat = Obat::get();

        return view('admin.obat.index', compact('obat'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'required|string|max:35',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer',
        ]);

        $obat = new Obat;
        $obat->nama_obat = $request->nama_obat;
        $obat->kemasan = $request->kemasan;
        $obat->stok = $request->stok;
        $obat->harga = $request->harga;
        $obat->save();

        return redirect()->route('obat.index')->with('message', 'Data Obat berhasil di Tambah')->with('type', 'success');
    }

    public function edit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'required|string|max:35',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer',
        ]);

        $obat->nama_obat = $request->nama_obat;
        $obat->kemasan = $request->kemasan;
        $obat->stok = $request->stok;
        $obat->harga = $request->harga;
        $obat->save();

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat berhasil di Ubah>')
            ->with('type', 'success');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat berhasil dihapus')
            ->with('type', 'success');
    }
}
