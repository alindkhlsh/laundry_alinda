@extends('layouts.app')

@section('title', 'Tambah Paket Layanan')
@section('heading', 'Tambah Paket Layanan')
@section('subheading', 'Tambahkan pilihan paket cuci atau setrika baru.')

@section('content')

<div class="content-card" style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 24px; border-bottom: 1px solid var(--card-border); padding-bottom: 16px;">
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a;">Formulir Paket Laundry</h3>
        <p style="font-size: 13px; color: #64748b;">Tentukan nama paket, harga, dan satuan unit cucian.</p>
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

    <form action="{{ route('paket.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="nama_paket">Nama Paket *</label>
            <input type="text" id="nama_paket" name="nama_paket" class="form-control" value="{{ old('nama_paket') }}" placeholder="Contoh: Cuci Kering Reguler" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="harga">Harga (Rp) *</label>
            <input type="number" id="harga" name="harga" class="form-control" value="{{ old('harga') }}" placeholder="Contoh: 6000" min="0" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="satuan">Satuan *</label>
            <select id="satuan" name="satuan" class="form-control" required>
                <option value="Kg" @selected(old('satuan') == 'Kg')>Kg (Kilogram)</option>
                <option value="Potong" @selected(old('satuan') == 'Potong')>Potong (Satuan)</option>
                <option value="Meter" @selected(old('satuan') == 'Meter')>Meter (Gorden / Karpet)</option>
                <option value="Pcs" @selected(old('satuan') == 'Pcs')>Pcs (Selimut / Bedcover)</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="deskripsi">Deskripsi Layanan</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control" placeholder="Contoh: Proses 2 hari selesai, pewangi premium.">{{ old('deskripsi') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 28px;">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle"></i> Simpan Paket
            </button>
            <a href="{{ route('paket.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
