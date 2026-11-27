<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    // Menampilkan semua paket
    public function index()
    {
        $pakets = Paket::latest()->get();

        return view('paket.index', compact('pakets'));
    }

    // Form tambah paket
    public function create()
    {
        return view('paket.create');
    }

    // Menyimpan paket
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        Paket::create($data);

        return redirect()->route('paket.index')
            ->with('success', 'Paket berhasil ditambahkan!');
    }

    // Form edit paket
    public function edit(Paket $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    // Memperbarui paket
    public function update(Request $request, Paket $paket)
    {
        $data = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        $paket->update($data);

        return redirect()->route('paket.index')
            ->with('success', 'Paket berhasil diperbarui!');
    }

    // Menghapus paket
    public function destroy(Paket $paket)
    {
        if ($paket->transaksis()->exists()) {
            return back()->with('error',
                'Paket masih digunakan dalam transaksi!');
        }

        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
