@extends('layouts.app')

@section('title', 'Data Transaksi Laundry')
@section('heading', 'Data Transaksi Laundry')
@section('subheading', 'Daftar riwayat dan status seluruh transaksi pesanan pelanggan.')

@section('content')

<!-- Ringkasan Transaksi -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <p>Total Pesanan</p>
            <h3>{{ $transaksis->count() }}</h3>
        </div>
        <div class="stat-icon purple">
            <i class="bi bi-receipt"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Pesanan Lunas</p>
            <h3 style="color: #10b981;">{{ $transaksis->where('status_bayar', 'lunas')->count() }}</h3>
        </div>
        <div class="stat-icon green">
            <i class="bi bi-check2-all"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Belum Lunas</p>
            <h3 style="color: #ef4444;">{{ $transaksis->where('status_bayar', 'belum lunas')->count() }}</h3>
        </div>
        <div class="stat-icon yellow">
            <i class="bi bi-hourglass-bottom"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Nilai Transaksi</p>
            <h3 style="font-size: 19px; color: #0f172a;">
                Rp{{ number_format($transaksis->sum('total_harga'), 0, ',', '.') }}
            </h3>
        </div>
        <div class="stat-icon blue">
            <i class="bi bi-cash-stack"></i>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-header-flex">
        <div>
            <h3 style="font-size: 17px; font-weight: 700; color: #1e293b;">Riwayat Transaksi</h3>
            <p style="font-size: 13px; color: #64748b;">Seluruh transaksi masuk tersusun rapi dari yang terbaru.</p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> + Pesan Laundry Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Pelanggan</th>
                    <th>Paket Layanan</th>
                    <th>Tanggal Masuk</th>
                    <th>Jumlah / Berat</th>
                    <th>Total Biaya</th>
                    <th>Pembayaran</th>
                    <th style="text-align: right; width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                    <tr>
                        <td><span style="color: #94a3b8; font-weight: 600;">{{ $loop->iteration }}</span></td>
                        <td>
                            <div style="font-weight: 700; color: #0f172a;">{{ $t->pelanggan->nama ?? '-' }}</div>
                            <div style="font-size: 12px; color: #94a3b8;">{{ $t->pelanggan->no_hp ?? '-' }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 500;">{{ $t->paket->nama_paket ?? '-' }}</span>
                        </td>
                        <td>
                            <span style="color: #475569;">{{ date('d M Y', strtotime($t->tanggal_transaksi)) }}</span>
                        </td>
                        <td>
                            <strong>{{ $t->berat }}</strong> <span style="color: #64748b; font-size: 12px;">{{ $t->paket->satuan ?? 'Kg' }}</span>
                        </td>
                        <td>
                            <strong style="color: #0f172a; font-size: 14px;">Rp{{ number_format($t->total_harga, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if($t->status_bayar == 'lunas')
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
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-secondary btn-sm" title="Lihat Nota">
                                    <i class="bi bi-receipt"></i> Nota
                                </a>

                                <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('transaksi.destroy', $t->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Hapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="bi bi-inbox" style="font-size: 36px; display: block; margin-bottom: 8px;"></i>
                            Belum ada riwayat pesanan laundry.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
