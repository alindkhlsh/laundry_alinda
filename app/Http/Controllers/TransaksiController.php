<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Paket;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'paket'])
            ->latest()
            ->get();

        return view('transaksi.index', compact('transaksis'));
    }

    // Menampilkan detail nota transaksi
    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['pelanggan', 'paket']);
        return view('transaksi.show', compact('transaksi'));
    }

    // Menampilkan form tambah transaksi
    public function create()
    {
        $pelanggans = Pelanggan::all();
        $pakets = Paket::all();

        return view('transaksi.create', compact(
            'pelanggans',
            'pakets'
        ));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'paket_id' => 'required|exists:pakets,id',
            'tanggal_transaksi' => 'required|date',
            'berat' => 'required|numeric|min:0.1',
            'status_bayar' => 'required|in:lunas,belum lunas',
        ]);

        $paket = Paket::findOrFail($data['paket_id']);

        $data['harga'] = $paket->harga;
        $data['total_harga'] = $paket->harga * $data['berat'];

        Transaksi::create($data);

        return redirect()->route('transaksi.index')
            ->with('success', 'Pesanan laundry berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Transaksi $transaksi)
    {
        $pelanggans = Pelanggan::all();
        $pakets = Paket::all();

        return view('transaksi.edit', compact(
            'transaksi',
            'pelanggans',
            'pakets'
        ));
    }

    // Memperbarui transaksi
    public function update(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'paket_id' => 'required|exists:pakets,id',
            'tanggal_transaksi' => 'required|date',
            'berat' => 'required|numeric|min:0.1',
            'status_bayar' => 'required|in:lunas,belum lunas',
        ]);

        $paket = Paket::findOrFail($data['paket_id']);

        $data['harga'] = $paket->harga;
        $data['total_harga'] = $paket->harga * $data['berat'];

        $transaksi->update($data);

        return redirect()->route('transaksi.index')
            ->with('success', 'Pesanan berhasil diperbarui!');
    }

    // Menghapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}
