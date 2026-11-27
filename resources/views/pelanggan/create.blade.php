@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('heading', 'Tambah Pelanggan')
@section('subheading', 'Daftarkan pelanggan baru ke dalam sistem Laundry Alinda.')

@section('content')

<div class="content-card" style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 24px; border-bottom: 1px solid var(--card-border); padding-bottom: 16px;">
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a;">Formulir Data Pelanggan</h3>
        <p style="font-size: 13px; color: #64748b;">Lengkapi informasi data pelanggan baru dengan benar.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="nama">Nama Lengkap Pelanggan *</label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                value="{{ old('nama') }}"
                placeholder="Contoh: Budi Santoso"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="no_hp">Nomor HP / WhatsApp *</label>
            <input
                type="text"
                id="no_hp"
                name="no_hp"
                class="form-control"
                value="{{ old('no_hp') }}"
                placeholder="Contoh: 081234567890"
                required
            >
        </div>

        <div class="form-group">
            <label class="form-label" for="alamat">Alamat Lengkap</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
                class="form-control"
                placeholder="Contoh: Jl. Mawar No. 12, RT 02/05"
            >{{ old('alamat') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 28px;">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle"></i> Simpan Pelanggan
            </button>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
