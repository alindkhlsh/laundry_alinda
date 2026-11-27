@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('heading', 'Data Pelanggan')
@section('subheading', 'Kelola informasi pelanggan setia Laundry Alinda.')

@section('content')

<div class="content-card">
    <div class="card-header-flex">
        <div>
            <h3 style="font-size: 17px; font-weight: 700; color: #1e293b;">Daftar Pelanggan</h3>
            <p style="font-size: 13px; color: #64748b;">Total {{ $pelanggans->count() }} pelanggan terdaftar dalam sistem.</p>
        </div>

        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> + Tambah Pelanggan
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
                    <th style="width: 60px;">No</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor WhatsApp / HP</th>
                    <th>Alamat</th>
                    <th style="text-align: right; width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $pelanggan)
                    <tr>
                        <td><span style="color: #94a3b8; font-weight: 600;">{{ $loop->iteration }}</span></td>
                        <td>
                            <div style="font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: bold;">
                                    {{ strtoupper(substr($pelanggan->nama, 0, 1)) }}
                                </div>
                                {{ $pelanggan->nama }}
                            </div>
                        </td>
                        <td>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pelanggan->no_hp) }}" target="_blank" style="text-decoration: none; color: #059669; font-weight: 500; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="bi bi-whatsapp"></i> {{ $pelanggan->no_hp }}
                            </a>
                        </td>
                        <td>
                            <span style="color: #64748b;">{{ $pelanggan->alamat ?: '-' }}</span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 6px;">
                                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-secondary btn-sm" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan {{ $pelanggan->nama }}?')">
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
                        <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="bi bi-people" style="font-size: 36px; display: block; margin-bottom: 8px;"></i>
                            Belum ada data pelanggan yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
