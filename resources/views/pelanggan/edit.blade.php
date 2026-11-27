@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('heading', 'Edit Pelanggan')
@section('subheading', 'Perbarui data pelanggan {{ $pelanggan->nama }}.')

@section('content')

<div class="content-card" style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 24px; border-bottom: 1px solid var(--card-border); padding-bottom: 16px;">
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a;">Ubah Data Pelanggan</h3>
        <p style="font-size: 13px; color: #64748b;">Perbarui informasi nomor kontak atau alamat pelanggan.</p>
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

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label" for="nama">Nama Lengkap Pelanggan *</label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                value="{{ old('nama', $pelanggan->nama) }}"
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
                value="{{ old('no_hp', $pelanggan->no_hp) }}"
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
            >{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 28px;">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Perbarui Pelanggan
            </button>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
