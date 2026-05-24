@extends('layouts.app')

@section('title', $motor->nama_motor)

@push('styles')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        text-decoration: none;
        font-size: 0.85rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 2rem;
        transition: color 0.2s;
    }
    .back-link:hover { color: var(--green); }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 2.5rem;
        align-items: start;
    }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
    }

    .detail-img-wrap {
        background: linear-gradient(135deg, var(--dark) 0%, #0a1a0a 100%);
        border: 1px solid var(--border);
        border-radius: 8px;
        aspect-ratio: 4/3;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .detail-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-img-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .hex-icon {
        width: 100px;
        height: 100px;
        background: rgba(57,255,20,0.1);
        clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-img-placeholder p {
        color: var(--muted);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .detail-content { display: flex; flex-direction: column; gap: 1.5rem; }

    .detail-title {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1;
    }

    .detail-title span { color: var(--green); }

    .spec-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1px;
        background: var(--border);
        border: 1px solid var(--border);
        border-radius: 6px;
        overflow: hidden;
    }

    .spec-box {
        background: var(--card);
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .spec-box .val {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 1.3rem;
        color: var(--green);
    }

    .spec-box .key {
        font-size: 0.7rem;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .info-table { border: 1px solid var(--border); border-radius: 6px; overflow: hidden; }
    .info-row { display: grid; grid-template-columns: 140px 1fr; border-bottom: 1px solid var(--border); }
    .info-row:last-child { border-bottom: none; }
    .info-label { background: rgba(57,255,20,0.05); padding: 12px 16px; font-size: 0.78rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; font-weight: 500; }
    .info-val { padding: 12px 16px; font-size: 0.9rem; }

    .harga-section {
        background: linear-gradient(135deg, rgba(57,255,20,0.08) 0%, transparent 100%);
        border: 1px solid rgba(57,255,20,0.3);
        border-radius: 6px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .harga-label { font-size: 0.78rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; }
    .harga-value { font-family: 'Barlow Condensed', sans-serif; font-weight: 900; font-size: 2rem; color: var(--green); }

    .deskripsi-section {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 20px;
    }

    .deskripsi-section h4 {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 10px;
    }

    .deskripsi-section p { font-size: 0.9rem; line-height: 1.7; color: #b0b0b0; }

    .action-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
</style>
@endpush

@section('content')

<a href="{{ route('motors.index') }}" class="back-link">← Kembali ke Katalog</a>

<div class="detail-grid">
    {{-- Gambar --}}
    <div>
        <div class="detail-img-wrap">
            @if($motor->gambar)
                <img src="{{ asset('storage/' . $motor->gambar) }}" alt="{{ $motor->nama_motor }}">
            @else
                <div class="detail-img-placeholder">
                    <div class="hex-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#39FF14" stroke-width="1.5">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <p>{{ $motor->seri }} Series — No Image</p>
                </div>
            @endif
        </div>

        {{-- Info tabel di bawah gambar --}}
        <div class="info-table" style="margin-top:1.5rem">
            <div class="info-row">
                <div class="info-label">Tipe Mesin</div>
                <div class="info-val">{{ $motor->tipe_mesin }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Transmisi</div>
                <div class="info-val">{{ $motor->transmisi }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Warna</div>
                <div class="info-val">{{ $motor->warna }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tahun</div>
                <div class="info-val">{{ $motor->tahun }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Seri</div>
                <div class="info-val">{{ $motor->seri }}</div>
            </div>
        </div>
    </div>

    {{-- Detail --}}
    <div class="detail-content">
        <div>
            <div style="margin-bottom:10px">
                <span class="badge badge-green">{{ $motor->seri }}</span>
                <span class="badge badge-gray" style="margin-left:6px">{{ $motor->tahun }}</span>
            </div>
            <h1 class="detail-title">{{ $motor->nama_motor }}</h1>
        </div>

        {{-- Spek utama --}}
        <div class="spec-grid">
            <div class="spec-box">
                <span class="val">{{ number_format($motor->cc) }}<small style="font-size:0.8rem">cc</small></span>
                <span class="key">Kapasitas</span>
            </div>
            <div class="spec-box">
                <span class="val">{{ $motor->tenaga_hp }}<small style="font-size:0.8rem">hp</small></span>
                <span class="key">Tenaga</span>
            </div>
            <div class="spec-box">
                <span class="val" style="font-size:1rem">{{ $motor->tahun }}</span>
                <span class="key">Tahun</span>
            </div>
        </div>

        {{-- Harga --}}
        <div class="harga-section">
            <div>
                <div class="harga-label">Harga OTR</div>
                <div class="harga-value">{{ $motor->harga_format }}</div>
            </div>
            <div style="color:var(--muted);font-size:0.78rem">*Harga estimasi</div>
        </div>

        {{-- Deskripsi --}}
        @if($motor->deskripsi)
        <div class="deskripsi-section">
            <h4>Tentang Motor Ini</h4>
            <p>{{ $motor->deskripsi }}</p>
        </div>
        @endif

        {{-- Aksi --}}
        <div class="action-buttons">
            <a href="{{ route('motors.edit', $motor) }}" class="btn btn-primary">Edit Data</a>
            <a href="{{ route('motors.index') }}" class="btn btn-outline">Kembali</a>
            <form action="{{ route('motors.destroy', $motor) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus motor ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>

@endsection
