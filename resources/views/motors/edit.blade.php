@extends('layouts.app')
@section('title', 'Edit: ' . $motor->nama_motor)
@include('motors._form_styles')

@section('content')

<a href="{{ route('motors.show', $motor) }}" class="back-link">← Kembali ke Detail</a>

<div class="page-header">
    <div>
        <h1>Edit <span>{{ $motor->nama_motor }}</span></h1>
        <p>Perbarui informasi motor di bawah ini</p>
    </div>
</div>

<form action="{{ route('motors.update', $motor) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    {{-- Informasi Utama --}}
    <div class="form-card">
        <div class="form-card-title">Informasi Utama</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="nama_motor">Nama Motor *</label>
                <input type="text" id="nama_motor" name="nama_motor"
                    value="{{ old('nama_motor', $motor->nama_motor) }}"
                    class="{{ $errors->has('nama_motor') ? 'is-invalid' : '' }}">
                @error('nama_motor') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="seri">Seri *</label>
                <select id="seri" name="seri" class="{{ $errors->has('seri') ? 'is-invalid' : '' }}">
                    @foreach(['Ninja','Z','Versys','W','KLX','Eliminator'] as $s)
                        <option value="{{ $s }}" {{ old('seri', $motor->seri) == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                @error('seri') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tahun">Tahun *</label>
                <input type="number" id="tahun" name="tahun"
                    value="{{ old('tahun', $motor->tahun) }}"
                    min="1990" max="{{ date('Y') + 1 }}"
                    class="{{ $errors->has('tahun') ? 'is-invalid' : '' }}">
                @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="warna">Warna *</label>
                <input type="text" id="warna" name="warna"
                    value="{{ old('warna', $motor->warna) }}"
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
                    value="{{ old('cc', $motor->cc) }}"
                    class="{{ $errors->has('cc') ? 'is-invalid' : '' }}">
                @error('cc') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tenaga_hp">Tenaga (HP) *</label>
                <input type="number" id="tenaga_hp" name="tenaga_hp"
                    value="{{ old('tenaga_hp', $motor->tenaga_hp) }}"
                    class="{{ $errors->has('tenaga_hp') ? 'is-invalid' : '' }}">
                @error('tenaga_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="tipe_mesin">Tipe Mesin *</label>
                <input type="text" id="tipe_mesin" name="tipe_mesin"
                    value="{{ old('tipe_mesin', $motor->tipe_mesin) }}"
                    class="{{ $errors->has('tipe_mesin') ? 'is-invalid' : '' }}">
                @error('tipe_mesin') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="transmisi">Transmisi *</label>
                <input type="text" id="transmisi" name="transmisi"
                    value="{{ old('transmisi', $motor->transmisi) }}"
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
                    value="{{ old('harga', $motor->harga) }}"
                    class="{{ $errors->has('harga') ? 'is-invalid' : '' }}">
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="gambar">Ganti Foto Motor (opsional)</label>
                @if($motor->gambar)
                    <div style="margin-bottom:10px">
                        <img src="{{ asset('storage/' . $motor->gambar) }}" style="max-height:120px;border-radius:4px;border:1px solid var(--border)">
                        <div style="font-size:0.75rem;color:var(--muted);margin-top:4px">Foto saat ini — upload baru untuk mengganti</div>
                    </div>
                @endif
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
                class="{{ $errors->has('deskripsi') ? 'is-invalid' : '' }}">{{ old('deskripsi', $motor->deskripsi) }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" class="btn btn-primary">Perbarui Data</button>
        <a href="{{ route('motors.show', $motor) }}" class="btn btn-outline">Batal</a>
        <form action="{{ route('motors.destroy', $motor) }}" method="POST" onsubmit="return confirm('Hapus motor ini secara permanen?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus Motor</button>
        </form>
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
