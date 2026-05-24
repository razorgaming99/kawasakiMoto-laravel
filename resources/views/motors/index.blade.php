@extends('layouts.app')

@section('title', 'Katalog Motor Sport Kawasaki')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, var(--dark) 0%, #0d1a0d 100%);
        border: 1px solid var(--border);
        border-left: 4px solid var(--green);
        border-radius: 8px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .hero::after {
        content: 'KAWASAKI';
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%);
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: 8rem;
        color: rgba(57,255,20,0.04);
        letter-spacing: 0.1em;
        pointer-events: none;
        white-space: nowrap;
    }

    .hero-stats {
        display: flex;
        gap: 2.5rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .stat { border-left: 2px solid var(--green); padding-left: 12px; }

    .stat-num {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: 2rem;
        color: var(--green);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-top: 2px;
    }

    /* Filter bar */
    .filter-bar {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-bar form {
        display: flex;
        gap: 0.75rem;
        flex: 1;
        flex-wrap: wrap;
    }

    .filter-bar input[type="text"] { flex: 1; min-width: 200px; }
    .filter-bar select { width: 160px; }

    /* Motor card */
    .motor-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 8px;
        overflow: hidden;
        transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
        display: flex;
        flex-direction: column;
    }

    .motor-card:hover {
        border-color: var(--green);
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(57,255,20,0.08);
    }

    .motor-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: var(--dark);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .motor-img-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, var(--dark) 0%, #0a1a0a 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        position: relative;
    }

    .motor-img-placeholder::before {
        content: '';
        width: 64px;
        height: 64px;
        background: rgba(57,255,20,0.1);
        clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
    }

    .motor-img-placeholder span {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.75rem;
        letter-spacing: 0.12em;
        color: var(--muted);
        text-transform: uppercase;
    }

    .motor-seri-tag {
        position: absolute;
        top: 12px;
        left: 12px;
        background: var(--green);
        color: var(--black);
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 3px 10px;
        border-radius: 2px;
    }

    .motor-body {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .motor-name {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: 1.2rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    .motor-specs {
        display: flex;
        gap: 1rem;
        margin: 10px 0;
        flex-wrap: wrap;
    }

    .spec-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .spec-val {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        color: var(--green);
    }

    .spec-key {
        font-size: 0.68rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .motor-harga {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--white);
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid var(--border);
    }

    .motor-footer {
        display: flex;
        gap: 8px;
        padding: 12px 1.25rem;
        border-top: 1px solid var(--border);
        background: rgba(0,0,0,0.2);
    }

    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        color: var(--muted);
    }

    .empty-state h3 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.5rem;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
</style>
@endpush

@section('content')

{{-- Hero --}}
<div class="hero">
    <div>
        <div class="page-header" style="margin-bottom: 0.5rem">
            <div>
                <h1>Katalog <span>Motor Sport</span><br>Kawasaki</h1>
                <p>Temukan motor impianmu dari lineup Kawasaki terbaik</p>
            </div>
            <a href="{{ route('motors.create') }}" class="btn btn-primary">+ Tambah Motor</a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <div class="stat-num">{{ $motors->total() }}</div>
                <div class="stat-label">Total Motor</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $seriList->count() }}</div>
                <div class="stat-label">Seri Tersedia</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $motors->currentPage() }}/{{ $motors->lastPage() }}</div>
                <div class="stat-label">Halaman</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('motors.index') }}">
        <input type="text" name="search" placeholder="Cari nama, seri, warna..." value="{{ request('search') }}">
        <select name="seri" onchange="this.form.submit()">
            <option value="">Semua Seri</option>
            @foreach($seriList as $seri)
                <option value="{{ $seri }}" {{ request('seri') == $seri ? 'selected' : '' }}>{{ $seri }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        @if(request()->hasAny(['search','seri']))
            <a href="{{ route('motors.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>
</div>

{{-- Grid --}}
@if($motors->count() > 0)
<div class="grid-3">
    @foreach($motors as $motor)
    <div class="motor-card">
        <div style="position:relative">
            @if($motor->gambar)
                <img src="{{ asset('storage/' . $motor->gambar) }}" alt="{{ $motor->nama_motor }}" style="width:100%;height:200px;object-fit:cover;">
            @else
                <div class="motor-img-placeholder">
                    <span>{{ $motor->seri }} Series</span>
                </div>
            @endif
            <div class="motor-seri-tag">{{ $motor->seri }}</div>
        </div>
        <div class="motor-body">
            <div class="motor-name">{{ $motor->nama_motor }}</div>
            <div style="font-size:0.78rem;color:var(--muted);margin-bottom:4px;">{{ $motor->tahun }} &bull; {{ $motor->warna }}</div>
            <div class="motor-specs">
                <div class="spec-item">
                    <span class="spec-val">{{ number_format($motor->cc) }}cc</span>
                    <span class="spec-key">Mesin</span>
                </div>
                <div class="spec-item">
                    <span class="spec-val">{{ $motor->tenaga_hp }} HP</span>
                    <span class="spec-key">Tenaga</span>
                </div>
            </div>
            <div class="motor-harga">{{ $motor->harga_format }}</div>
        </div>
        <div class="motor-footer">
            <a href="{{ route('motors.show', $motor) }}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center">Detail</a>
            <a href="{{ route('motors.edit', $motor) }}" class="btn btn-outline btn-sm">Edit</a>
            <form action="{{ route('motors.destroy', $motor) }}" method="POST" onsubmit="return confirm('Hapus motor ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="pagination">
    {{ $motors->appends(request()->query())->links('vendor.pagination.custom') }}
</div>

@else
<div class="empty-state">
    <h3>Tidak ada motor ditemukan</h3>
    <p>Coba ubah filter pencarian atau <a href="{{ route('motors.index') }}" style="color:var(--green)">lihat semua motor</a></p>
</div>
@endif

@endsection
