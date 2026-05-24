@extends('layouts.app')

@section('title', 'Kelola Seri Motor')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--kawasaki-green);">
                <i class="bi bi-tags-fill me-2"></i>Seri Motor Kawasaki
            </h2>
            <p class="text-muted mb-0">Kelola kategori seri motor dan lihat relasi dengan data motor</p>
        </div>
        <a href="{{ route('seri.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>Tambah Seri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Seri Cards (data dari relasi hasMany) --}}
    <div class="row g-4">
        @forelse($seriList as $seri)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; overflow:hidden;">
                <div class="card-header text-white fw-bold py-3"
                     style="background: linear-gradient(135deg, #1a472a 0%, #2d8c47 100%);">
                    <i class="bi bi-lightning-charge-fill me-2"></i>{{ $seri->nama_seri }}
                </div>
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $seri->kategori }}</span>
                    <p class="text-muted small">{{ Str::limit($seri->deskripsi, 100) }}</p>

                    {{-- Menampilkan data relasi: jumlah motor (hasMany) --}}
                    <div class="d-flex align-items-center mt-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2"
                             style="width:40px;height:40px;background:#e8f5e9;">
                            <span class="fw-bold" style="color:#2d8c47;">{{ $seri->motors->count() }}</span>
                        </div>
                        <small class="text-muted">Motor terdaftar</small>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2 pb-3">
                    <a href="{{ route('seri.show', $seri) }}" class="btn btn-sm btn-outline-success flex-fill">
                        <i class="bi bi-eye me-1"></i>Detail
                    </a>
                    <a href="{{ route('seri.edit', $seri) }}" class="btn btn-sm btn-outline-warning flex-fill">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('seri.destroy', $seri) }}" method="POST"
                          onsubmit="return confirm('Hapus seri {{ $seri->nama_seri }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-tags" style="font-size:3rem;color:#ccc;"></i>
            <p class="text-muted mt-2">Belum ada seri motor. <a href="{{ route('seri.create') }}">Tambah sekarang</a>.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
