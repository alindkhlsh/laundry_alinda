@extends('layouts.app')

@section('title', 'Nota Transaksi #' . $transaksi->id)
@section('heading', 'Nota Transaksi')
@section('subheading', 'Detail bukti transaksi pesanan pelanggan Laundry Alinda.')

@section('content')

<div style="max-width: 650px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bi bi-printer-fill"></i> Cetak Struk / Nota
        </button>
    </div>

    <!-- Card Nota Kasir -->
    <div class="content-card" id="nota-print" style="padding: 35px; border: 1px dashed #cbd5e1; box-shadow: var(--shadow-md);">
        <!-- Header Nota -->
        <div style="text-align: center; border-bottom: 2px dashed #e2e8f0; padding-bottom: 20px; margin-bottom: 20px;">
            <div style="font-size: 24px; font-weight: 800; color: #1e3a8a; letter-spacing: -0.5px;">LAUNDRY ALINDA</div>
            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Layanan Cuci Kering, Setrika, dan Express Bersih Wangi</p>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">Jl. Raya Alinda No. 88 | WhatsApp: 0812-XXXX-XXXX</div>
        </div>

        <!-- Info Invoice -->
        <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 18px; color: #334155;">
            <div>
                <div><strong>No. Invoice:</strong> #INV-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div style="margin-top: 4px;"><strong>Tanggal:</strong> {{ date('d F Y', strtotime($transaksi->tanggal_transaksi)) }}</div>
            </div>
            <div style="text-align: right;">
                <div><strong>Pelanggan:</strong> {{ $transaksi->pelanggan->nama ?? '-' }}</div>
                <div style="margin-top: 4px;"><strong>No. HP:</strong> {{ $transaksi->pelanggan->no_hp ?? '-' }}</div>
            </div>
        </div>

        <!-- Rincian Layanan Table -->
        <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 13.5px;">
            <thead>
                <tr style="border-bottom: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0; background: #f8fafc;">
                    <th style="padding: 10px; text-align: left;">Paket Layanan</th>
                    <th style="padding: 10px; text-align: center;">Jumlah</th>
                    <th style="padding: 10px; text-align: right;">Tarif</th>
                    <th style="padding: 10px; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom: 1px dashed #e2e8f0;">
                    <td style="padding: 14px 10px;">
                        <strong>{{ $transaksi->paket->nama_paket ?? '-' }}</strong>
                        <div style="font-size: 11.5px; color: #94a3b8;">{{ $transaksi->paket->deskripsi ?? '' }}</div>
                    </td>
                    <td style="padding: 14px 10px; text-align: center;">
                        {{ $transaksi->berat }} {{ $transaksi->paket->satuan ?? 'Kg' }}
                    </td>
                    <td style="padding: 14px 10px; text-align: right;">
                        Rp{{ number_format($transaksi->harga, 0, ',', '.') }}
                    </td>
                    <td style="padding: 14px 10px; text-align: right; font-weight: 700;">
                        Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Ringkasan Total & Status -->
        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 16px; margin-top: 10px;">
            <div>
                <span style="font-size: 12px; color: #64748b; text-transform: uppercase;">Status Pembayaran:</span>
                <div style="margin-top: 4px;">
                    @if($transaksi->status_bayar == 'lunas')
                        <span class="badge badge-success" style="font-size: 13px; padding: 6px 14px;">
                            <i class="bi bi-check-circle-fill"></i> LUNAS
                        </span>
                    @else
                        <span class="badge badge-danger" style="font-size: 13px; padding: 6px 14px;">
                            <i class="bi bi-clock-fill"></i> BELUM LUNAS
                        </span>
                    @endif
                </div>
            </div>
            <div style="text-align: right;">
                <span style="font-size: 13px; color: #64748b;">TOTAL PEMBAYARAN:</span>
                <div style="font-size: 26px; font-weight: 800; color: #1d4ed8;">
                    Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Footer Nota -->
        <div style="text-align: center; border-top: 2px dashed #e2e8f0; margin-top: 30px; padding-top: 20px; font-size: 12px; color: #94a3b8;">
            <p>Terima kasih telah mempercayakan pakaian Anda kepada <strong>Laundry Alinda</strong>!</p>
            <p style="margin-top: 3px;">Simpan nota ini sebagai bukti saat pengambilan pakaian.</p>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #nota-print, #nota-print * {
        visibility: visible;
    }
    #nota-print {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

@endsection
