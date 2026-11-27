@extends('layouts.app')

@section('title', 'Pesan Laundry Baru')
@section('heading', 'Pesan Laundry Baru')
@section('subheading', 'Input data penerimaan pesanan cuci baru dari pelanggan.')

@section('content')

<div class="content-card" style="max-width: 780px; margin: 0 auto;">
    <div style="margin-bottom: 24px; border-bottom: 1px solid var(--card-border); padding-bottom: 16px;">
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a;">Formulir Pesanan Laundry</h3>
        <p style="font-size: 13px; color: #64748b;">Pilih pelanggan, paket laundry, dan timbang berat pakaian.</p>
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

    @if($pelanggans->isEmpty() || $pakets->isEmpty())
        <div class="alert alert-danger">
            <i class="bi bi-info-circle-fill"></i>
            <span>Data master pelanggan atau paket masih kosong. Silakan lengkapi terlebih dahulu sebelum membuat transaksi.</span>
        </div>
    @else
    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="pelanggan_id">Pilih Pelanggan *</label>
            <select name="pelanggan_id" id="pelanggan_id" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" @selected(old('pelanggan_id') == $pelanggan->id)>
                        {{ $pelanggan->nama }} ({{ $pelanggan->no_hp }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label" for="paket">Paket Laundry *</label>
                <select name="paket_id" id="paket" class="form-control" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($pakets as $paket)
                        <option value="{{ $paket->id }}"
                            data-harga="{{ $paket->harga }}"
                            data-satuan="{{ $paket->satuan }}"
                            @selected(old('paket_id') == $paket->id)>
                            {{ $paket->nama_paket }} - Rp{{ number_format($paket->harga, 0, ',', '.') }} / {{ $paket->satuan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi *</label>
                <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="form-control"
                    value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label" id="labelBerat" for="berat">Jumlah / Berat Cucian *</label>
                <input type="number" name="berat" id="berat" class="form-control"
                    min="0.1" step="any" value="{{ old('berat', 1) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Harga Satuan</label>
                <input type="text" id="harga" class="form-control" readonly style="background: #f8fafc; font-weight: 600;" placeholder="Rp0">
            </div>
        </div>

        <!-- Highlight Total Biaya -->
        <div style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px; margin: 20px 0; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="font-size: 13px; color: #1e40af; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total Tagihan Biaya</span>
                <div style="font-size: 13px; color: #3b82f6;">Otomatis dihitung berdasarkan paket & berat</div>
            </div>
            <div id="total" style="font-size: 28px; font-weight: 800; color: #1d4ed8;">
                Rp0
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="status_bayar">Status Pembayaran *</label>
            <select name="status_bayar" id="status_bayar" class="form-control" required>
                <option value="belum lunas" @selected(old('status_bayar') == 'belum lunas')>Belum Lunas (Bayar Nanti Saat Ambil)</option>
                <option value="lunas" @selected(old('status_bayar') == 'lunas')>Lunas (Sudah Dibayar)</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 28px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                <i class="bi bi-printer"></i> Simpan & Buat Pesanan
            </button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
    @endif
</div>

<script>
    const paket = document.getElementById('paket');
    const berat = document.getElementById('berat');
    const harga = document.getElementById('harga');
    const total = document.getElementById('total');
    const labelBerat = document.getElementById('labelBerat');

    function hitungTotal() {
        if (!paket) return;
        const option = paket.options[paket.selectedIndex];
        const nilaiHarga = Number(option?.dataset.harga || 0);
        const jumlah = Number(berat.value || 0);
        const satuan = option?.dataset.satuan || 'Kg';

        labelBerat.textContent = 'Berat Cucian (' + satuan + ') *';
        harga.value = 'Rp ' + nilaiHarga.toLocaleString('id-ID');
        total.textContent = 'Rp ' + (nilaiHarga * jumlah).toLocaleString('id-ID');
    }

    if (paket && berat) {
        paket.addEventListener('change', hitungTotal);
        berat.addEventListener('input', hitungTotal);
        hitungTotal();
    }
</script>

@endsection
