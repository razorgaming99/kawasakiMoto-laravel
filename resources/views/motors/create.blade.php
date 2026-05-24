@extends('layouts.app')
@section('title', 'Tambah Motor Baru')
@include('motors._form_styles')

@section('content')

<a href="{{ route('motors.index') }}" class="back-link">← Kembali ke Katalog</a>

<div class="page-header">
    <div>
        <h1>Tambah <span>Motor Baru</span></h1>
        <p>Isi data motor Kawasaki yang ingin ditambahkan ke katalog</p>
    </div>
</div>

<form action="{{ route('motors.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Informasi Utama --}}
    <div class="form-card">
        <div class="form-card-title">Informasi Utama</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="nama_motor">Nama Motor *</label>
                <input type="text" id="nama_motor" name="nama_motor"
                    value="{{ old('nama_motor') }}"
                    placeholder="cth: Kawasaki Ninja ZX-10R"
                    class="{{ $errors->has('nama_motor') ? 'is-invalid' : '' }}">
                @error('nama_motor') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="seri">Seri *</label>
                <select id="seri" name="seri" class="{{ $errors->has('seri') ? 'is-invalid' : '' }}">
                    <option value="">— Pilih Seri —</option>
                    @foreach(['Ninja','Z','Versys','W','KLX','Eliminator'] as $s)
                        <option value="{{ $s }}" {{ old('seri') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                @error('seri') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tahun">Tahun *</label>
                <input type="number" id="tahun" name="tahun"
                    value="{{ old('tahun', date('Y')) }}"
                    min="1990" max="{{ date('Y') + 1 }}"
                    class="{{ $errors->has('tahun') ? 'is-invalid' : '' }}">
                @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="warna">Warna *</label>
                <input type="text" id="warna" name="warna"
                    value="{{ old('warna') }}"
                    placeholder="cth: Lime Green / Ebony"
                    class="{{ $errors->has('warna') ? 'is-invalid' : '' }}">
                @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- Spesifikasi Teknis --}}
    <div class="form-card">
        <div class="form-card-title">Spesifikasi Teknis</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="cc">Kapasitas Mesin (cc) *</label>
                <input type="number" id="cc" name="cc"
                    value="{{ old('cc') }}"
                    placeholder="cth: 998"
                    class="{{ $errors->has('cc') ? 'is-invalid' : '' }}">
                @error('cc') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tenaga_hp">Tenaga (HP) *</label>
                <input type="number" id="tenaga_hp" name="tenaga_hp"
                    value="{{ old('tenaga_hp') }}"
                    placeholder="cth: 200"
                    class="{{ $errors->has('tenaga_hp') ? 'is-invalid' : '' }}">
                @error('tenaga_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tipe_mesin">Tipe Mesin *</label>
                <input type="text" id="tipe_mesin" name="tipe_mesin"
                    value="{{ old('tipe_mesin') }}"
                    placeholder="cth: 4-silinder segaris DOHC"
                    class="{{ $errors->has('tipe_mesin') ? 'is-invalid' : '' }}">
                @error('tipe_mesin') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="transmisi">Transmisi *</label>
                <input type="text" id="transmisi" name="transmisi"
                    value="{{ old('transmisi') }}"
                    placeholder="cth: Manual 6-percepatan"
                    class="{{ $errors->has('transmisi') ? 'is-invalid' : '' }}">
                @error('transmisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- Harga & Gambar --}}
    <div class="form-card">
        <div class="form-card-title">Harga & Gambar</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="harga">Harga (Rp) *</label>
                <input type="number" id="harga" name="harga"
                    value="{{ old('harga') }}"
                    placeholder="cth: 485000000"
                    class="{{ $errors->has('harga') ? 'is-invalid' : '' }}">
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="gambar">Foto Motor (opsional)</label>
                <input type="file" id="gambar" name="gambar" accept="image/*"
                    onchange="previewImage(this)"
                    class="{{ $errors->has('gambar') ? 'is-invalid' : '' }}">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <img id="imgPreview" class="img-preview" src="" alt="Preview">
            </div>
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi"
                placeholder="Deskripsi singkat tentang motor ini..."
                class="{{ $errors->has('deskripsi') ? 'is-invalid' : '' }}">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">Simpan Motor</button>
        <a href="{{ route('motors.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('imgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
