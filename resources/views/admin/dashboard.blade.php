@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan performa dan operasional laundry Anda hari ini.')

@section('content')

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <p>Total Pelanggan</p>
            <h3>{{ \App\Models\Pelanggan::count() }}</h3>
        </div>
        <div class="stat-icon blue">
            <i class="bi bi-people-fill"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Transaksi</p>
            <h3>{{ \App\Models\Transaksi::count() }}</h3>
        </div>
        <div class="stat-icon purple">
            <i class="bi bi-receipt-cutoff"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Layanan Paket</p>
            <h3>{{ \App\Models\Paket::count() }}</h3>
        </div>
        <div class="stat-icon yellow">
            <i class="bi bi-box-seam"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Pendapatan (Lunas)</p>
            <h3 style="font-size: 20px; color: #10b981;">
                Rp{{ number_format(\App\Models\Transaksi::where('status_bayar','lunas')->sum('total_harga'), 0, ',', '.') }}
            </h3>
        </div>
        <div class="stat-icon green">
            <i class="bi bi-wallet2"></i>
        </div>
    </div>
</div>

<!-- Quick Shortcuts -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 28px;">
    <a href="{{ route('transaksi.create') }}" class="content-card" style="text-decoration: none; padding: 20px; border-left: 4px solid var(--primary); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi bi-plus-circle"></i>
            </div>
            <div>
                <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 3px;">Pesanan Baru</h4>
                <p style="font-size: 12.5px; color: #64748b;">Buat transaksi laundry baru</p>
            </div>
        </div>
    </a>

    <a href="{{ route('pelanggan.create') }}" class="content-card" style="text-decoration: none; padding: 20px; border-left: 4px solid #10b981; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi bi-person-plus"></i>
            </div>
            <div>
                <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 3px;">Tambah Pelanggan</h4>
                <p style="font-size: 12.5px; color: #64748b;">Registrasi data pelanggan baru</p>
            </div>
        </div>
    </a>

    <a href="{{ route('paket.index') }}" class="content-card" style="text-decoration: none; padding: 20px; border-left: 4px solid #8b5cf6; transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #f5f3ff; color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                <i class="bi bi-tags"></i>
            </div>
            <div>
                <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 3px;">Kelola Paket</h4>
                <p style="font-size: 12.5px; color: #64748b;">Atur tarif dan jenis paket</p>
            </div>
        </div>
    </a>
</div>

<!-- Recent Transactions Card -->
<div class="content-card">
    <div class="card-header-flex">
        <div>
            <h3 style="font-size: 17px; font-weight: 700; color: #1e293b;">Transaksi Terbaru</h3>
            <p style="font-size: 13px; color: #64748b;">5 transaksi terakhir yang masuk ke sistem.</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">
            Lihat Semua Transaksi <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Paket Layanan</th>
                    <th>Berat / Jumlah</th>
                    <th>Total Biaya</th>
                    <th>Status Pembayaran</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Transaksi::with(['pelanggan','paket'])->latest()->take(5)->get() as $transaksi)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $transaksi->pelanggan->nama ?? '-' }}</div>
                            <div style="font-size: 12px; color: #94a3b8;">{{ $transaksi->pelanggan->no_hp ?? '-' }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 500;">{{ $transaksi->paket->nama_paket ?? '-' }}</span>
                        </td>
                        <td>{{ $transaksi->berat }} Kg</td>
                        <td>
                            <strong style="color: #0f172a;">Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if($transaksi->status_bayar == 'lunas')
                                <span class="badge badge-success">
                                    <i class="bi bi-check-circle-fill"></i> Lunas
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    <i class="bi bi-exclamation-circle-fill"></i> Belum Lunas
                                </span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-secondary btn-sm" title="Detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 35px; color: #94a3b8;">
                            <i class="bi bi-inbox" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                            Belum ada transaksi laundry yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
