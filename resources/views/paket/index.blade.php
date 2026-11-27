@extends('layouts.app')

@section('title', 'Data Paket Layanan')
@section('heading', 'Data Paket Layanan')
@section('subheading', 'Kelola daftar harga dan jenis paket cuci di Laundry Alinda.')

@section('content')

<!-- Highlight Cards Paket -->
<div class="stats-grid">
    @forelse($pakets as $p)
        <div class="stat-card">
            <div class="stat-info">
                <p>{{ $p->satuan }}</p>
                <h3 style="font-size: 19px; color: #1e293b;">{{ $p->nama_paket }}</h3>
                <div style="font-size: 17px; font-weight: 700; color: #2563eb; margin-top: 4px;">
                    Rp{{ number_format($p->harga, 0, ',', '.') }}
                </div>
            </div>
            <div class="stat-icon blue">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    @empty
        <div class="stat-card">
            <div class="stat-info">
                <p>Status Layanan</p>
                <h3>0 Paket</h3>
            </div>
        </div>
    @endforelse
</div>

<div class="content-card">
    <div class="card-header-flex">
        <div>
            <h3 style="font-size: 17px; font-weight: 700; color: #1e293b;">Daftar Paket Laundry</h3>
            <p style="font-size: 13px; color: #64748b;">Pengaturan tarif layanan cuci, setrika, maupun express.</p>
        </div>

        <a href="{{ route('paket.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> + Tambah Paket Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Paket Layanan</th>
                    <th>Harga / Tarif</th>
                    <th>Satuan Hitung</th>
                    <th>Deskripsi Layanan</th>
                    <th style="text-align: right; width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pakets as $paket)
                    <tr>
                        <td><span style="color: #94a3b8; font-weight: 600;">{{ $loop->iteration }}</span></td>
                        <td>
                            <strong style="color: #0f172a; font-size: 14px;">{{ $paket->nama_paket }}</strong>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: #059669;">Rp{{ number_format($paket->harga, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $paket->satuan }}</span>
                        </td>
                        <td>
                            <span style="color: #64748b;">{{ $paket->deskripsi ?: '-' }}</span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('paket.edit', $paket->id) }}" class="btn btn-secondary btn-sm" title="Edit Paket">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('paket.destroy', $paket->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket {{ $paket->nama_paket }}?')">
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
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="bi bi-tags" style="font-size: 36px; display: block; margin-bottom: 8px;"></i>
                            Belum ada paket laundry yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
