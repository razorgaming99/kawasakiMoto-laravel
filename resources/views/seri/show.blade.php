@extends('layouts.app')

@section('title', 'Detail Seri ' . $seri->nama_seri)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('seri.index') }}">Seri Motor</a></li>
            <li class="breadcrumb-item active">{{ $seri->nama_seri }}</li>
        </ol>
    </nav>

    {{-- Seri Header --}}
    <div class="card border-0 shadow mb-4" style="border-radius:12px;overflow:hidden;">
        <div class="card-body p-4"
             style="background: linear-gradient(135deg, #1a472a 0%, #2d8c47 100%); color:white;">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-lightning-charge-fill me-2"></i>Kawasaki {{ $seri->nama_seri }} Series
                    </h2>
                    <span class="badge bg-white text-success fs-6">{{ $seri->kategori }}</span>
                    <p class="mt-3 mb-0" style="opacity:.9;">{{ $seri->deskripsi }}</p>
                </div>
                <div class="text-end">
                    <div class="display-4 fw-bold">{{ $seri->motors->count() }}</div>
                    <small>Model tersedia</small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-grid-3x3-gap-fill me-2" style="color:#2d8c47;"></i>
            Motor dalam Seri Ini
            {{-- ↑ Data relasi: Motor yang berelasi dengan SeriMotor (hasMany → motors) --}}
        </h5>
        <a href="{{ route('seri.edit', $seri) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit Seri
        </a>
    </div>

    {{-- Daftar motor berelasi (data dari relasi Eloquent hasMany) --}}
    @if($seri->motors->isEmpty())
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Belum ada motor yang terdaftar di seri ini.
            <a href="{{ route('motors.create') }}" class="alert-link">Tambah motor baru</a>.
        </div>
    @else
        <div class="row g-3">
            @foreach($seri->motors->sortByDesc('tahun') as $motor)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:10px;overflow:hidden;">
                    @if($motor->gambar)
                        <img src="{{ asset('storage/' . $motor->gambar) }}"
                             class="card-img-top" style="height:160px;object-fit:cover;"
                             alt="{{ $motor->nama_motor }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:160px;background:linear-gradient(135deg,#1a472a,#2d8c47);">
                            <i class="bi bi-bicycle text-white" style="font-size:3rem;"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">{{ $motor->nama_motor }}</h6>
                        <div class="d-flex gap-2 flex-wrap mb-2">
                            <span class="badge bg-light text-dark">{{ $motor->tahun }}</span>
                            <span class="badge bg-light text-dark">{{ $motor->cc }} cc</span>
                            <span class="badge bg-light text-dark">{{ $motor->tenaga_hp }} HP</span>
                        </div>
                        <p class="fw-semibold mb-0" style="color:#2d8c47;">{{ $motor->harga_format }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="{{ route('motors.show', $motor) }}"
                           class="btn btn-sm btn-outline-success w-100">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('seri.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Seri
        </a>
    </div>
</div>
@endsection
