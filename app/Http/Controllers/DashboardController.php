<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = DB::table('pelanggans')->count();

        $totalTransaksi = DB::table('transaksis')->count();

        $totalPendapatan = DB::table('transaksis')
            ->where('status_bayar', 'lunas')
            ->sum('total_harga');

        $belumLunas = DB::table('transaksis')
            ->where('status_bayar', 'belum lunas')
            ->count();

        $transaksiTerbaru = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->join('pakets', 'transaksis.paket_id', '=', 'pakets.id')
            ->select(
                'transaksis.*',
                'pelanggans.nama as nama_pelanggan',
                'pakets.nama_paket'
            )
            ->orderByDesc('transaksis.created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalPelanggan',
            'totalTransaksi',
            'totalPendapatan',
            'belumLunas',
            'transaksiTerbaru'
        ));
    }
}
