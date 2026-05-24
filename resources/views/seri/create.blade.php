@extends('layouts.app')

@section('title', 'Tambah Seri Motor')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow" style="border-radius:12px;overflow:hidden;">
                <div class="card-header py-3 text-white fw-bold"
                     style="background:linear-gradient(135deg,#1a472a,#2d8c47);">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Seri Motor Baru
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('seri.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Seri <span class="text-danger">*</span></label>
                            <input type="text" name="nama_seri"
                                   class="form-control @error('nama_seri') is-invalid @enderror"
                                   value="{{ old('nama_seri') }}"
                                   placeholder="cth: Ninja, Z, Versys, W">
                            @error('nama_seri')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach(['Sport / Supersport','Naked / Supernaked','Adventure Tourer','Classic / Retro','Street / Urban'] as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="4"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Deskripsi singkat tentang seri ini...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-1"></i>Simpan Seri
                            </button>
                            <a href="{{ route('seri.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
