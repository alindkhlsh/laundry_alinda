@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('heading', 'Dashboard Kasir')
@section('subheading', 'Selamat datang di kasir Laundry Alinda. Kelola transaksi harian dengan cepat.')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <p>Total Transaksi</p>
            <h3>{{ \App\Models\Transaksi::count() }}</h3>
        </div>
        <div class="stat-icon purple">
            <i class="bi bi-receipt"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Transaksi Lunas</p>
            <h3 style="color: #10b981;">{{ \App\Models\Transaksi::where('status_bayar','lunas')->count() }}</h3>
        </div>
        <div class="stat-icon green">
            <i class="bi bi-check2-circle"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Belum Lunas</p>
            <h3 style="color: #ef4444;">{{ \App\Models\Transaksi::where('status_bayar','belum_lunas')->count() }}</h3>
        </div>
        <div class="stat-icon yellow">
            <i class="bi bi-hourglass-split"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Pelanggan</p>
            <h3>{{ \App\Models\Pelanggan::count() }}</h3>
        </div>
        <div class="stat-icon blue">
            <i class="bi bi-people"></i>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-header-flex">
        <div>
            <h3 style="font-size: 17px; font-weight: 700; color: #1e293b;">Aktivitas Pesanan Laundry Terbaru</h3>
            <p style="font-size: 13px; color: #64748b;">Daftar transaksi kasir yang baru diproses.</p>
        </div>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> + Buat Pesanan Laundry
        </a>
    </div>

    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Paket Layanan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Transaksi::with(['pelanggan','paket'])->latest()->take(6)->get() as $transaksi)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $transaksi->pelanggan->nama ?? '-' }}</div>
                            <div style="font-size: 12px; color: #94a3b8;">{{ $transaksi->pelanggan->no_hp ?? '-' }}</div>
                        </td>
                        <td>{{ $transaksi->paket->nama_paket ?? '-' }}</td>
                        <td>{{ $transaksi->berat }} Kg</td>
                        <td><strong>Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($transaksi->status_bayar == 'lunas')
                                <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                            @else
                                <span class="badge badge-danger"><i class="bi bi-exclamation-circle-fill"></i> Belum Lunas</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 35px; color: #94a3b8;">
                            <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                            Belum ada pesanan aktif.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
