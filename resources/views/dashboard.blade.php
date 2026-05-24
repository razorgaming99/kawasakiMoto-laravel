@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    /* ── STAT CARDS ── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: border-color 0.2s, transform 0.2s;
    }

    .stat-card:hover {
        border-color: var(--green);
        transform: translateY(-2px);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 3px;
        height: 100%;
        background: var(--green);
        opacity: 0;
        transition: opacity 0.2s;
    }

    .stat-card:hover::after { opacity: 1; }

    .stat-icon {
        width: 40px;
        height: 40px;
        background: rgba(57,255,20,0.1);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .stat-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--muted);
        margin-bottom: 6px;
    }

    .stat-value {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: 2rem;
        color: var(--white);
        line-height: 1;
    }

    .stat-value.green { color: var(--green); }

    .stat-sub {
        font-size: 0.75rem;
        color: var(--muted);
        margin-top: 6px;
    }

    /* ── SECTION TITLE ── */
    .section-title {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--green);
        margin-bottom: 1rem;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* ── DASHBOARD LAYOUT ── */
    .dash-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 900px) { .dash-grid { grid-template-columns: 1fr; } }

    .dash-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 1.5rem;
    }

    /* ── SERI BAR CHART ── */
    .bar-item {
        margin-bottom: 14px;
    }

    .bar-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
    }

    .bar-name {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .bar-count {
        font-size: 0.8rem;
        color: var(--muted);
    }

    .bar-track {
        height: 6px;
        background: var(--border);
        border-radius: 3px;
        overflow: hidden;
    }

    .bar-fill {
        height: 100%;
        background: var(--green);
        border-radius: 3px;
        transition: width 0.6s ease;
    }

    /* ── RECENT TABLE ── */
    .recent-table {
        width: 100%;
        border-collapse: collapse;
    }

    .recent-table th {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--muted);
        padding: 10px 12px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        font-weight: 700;
    }

    .recent-table td {
        padding: 12px;
        font-size: 0.88rem;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .recent-table tr:last-child td { border-bottom: none; }
    .recent-table tr:hover td { background: rgba(57,255,20,0.03); }

    /* ── QUICK ACTIONS ── */
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
    }

    .action-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 1.25rem;
        text-align: center;
        text-decoration: none;
        color: var(--white);
        transition: border-color 0.2s, background 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    .action-card:hover {
        border-color: var(--green);
        background: rgba(57,255,20,0.04);
        color: var(--green);
    }

    .action-icon {
        width: 44px;
        height: 44px;
        background: rgba(57,255,20,0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }

    .action-label {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    /* ── WELCOME BANNER ── */
    .welcome-banner {
        background: linear-gradient(135deg, var(--dark) 0%, #0d1a0d 100%);
        border: 1px solid var(--border);
        border-left: 4px solid var(--green);
        border-radius: 8px;
        padding: 2rem 2.5rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: 'ADMIN';
        position: absolute;
        right: -10px;
        top: 50%;
        transform: translateY(-50%);
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: 6rem;
        color: rgba(57,255,20,0.04);
        pointer-events: none;
    }

    .welcome-title {
        font-family: 'Barlow Condensed', sans-serif;
        font-weight: 900;
        font-size: 1.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1;
    }

    .welcome-title span { color: var(--green); }

    .welcome-sub {
        color: var(--muted);
        font-size: 0.85rem;
        margin-top: 6px;
    }

    .badge-green {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: rgba(57,255,20,0.15);
        color: var(--green);
        border: 1px solid rgba(57,255,20,0.3);
    }
</style>
@endpush

@section('content')

{{-- Welcome Banner --}}
<div class="welcome-banner">
    <div>
        <div class="welcome-title">Selamat Datang, <span>{{ Auth::user()->name }}</span></div>
        <div class="welcome-sub">{{ now()->translatedFormat('l, d F Y') }} &bull; KawasakiMoto Admin Panel</div>
    </div>
    <div>
        <span class="badge-green">● Online</span>
    </div>
</div>

{{-- Stats Grid --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏍️</div>
        <div class="stat-label">Total Motor</div>
        <div class="stat-value green">{{ $totalMotor }}</div>
        <div class="stat-sub">Motor tersedia di katalog</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📂</div>
        <div class="stat-label">Jumlah Seri</div>
        <div class="stat-value">{{ $totalSeri }}</div>
        <div class="stat-sub">Seri berbeda terdaftar</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⚡</div>
        <div class="stat-label">Tenaga Tertinggi</div>
        <div class="stat-value">{{ $maxHP }}<small style="font-size:1rem"> HP</small></div>
        <div class="stat-sub">Di antara semua motor</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔧</div>
        <div class="stat-label">CC Tertinggi</div>
        <div class="stat-value">{{ number_format($maxCC) }}<small style="font-size:1rem">cc</small></div>
        <div class="stat-sub">Kapasitas mesin terbesar</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-label">Harga Tertinggi</div>
        <div class="stat-value" style="font-size:1.3rem">{{ $hargaTertinggi ? 'Rp ' . number_format($hargaTertinggi->harga, 0, ',', '.') : '-' }}</div>
        <div class="stat-sub">{{ $hargaTertinggi?->nama_motor }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏷️</div>
        <div class="stat-label">Harga Terendah</div>
        <div class="stat-value" style="font-size:1.3rem">{{ $hargaTerendah ? 'Rp ' . number_format($hargaTerendah->harga, 0, ',', '.') : '-' }}</div>
        <div class="stat-sub">{{ $hargaTerendah?->nama_motor }}</div>
    </div>
</div>

{{-- Charts + Recent --}}
<div class="dash-grid">

    {{-- Distribusi per Seri --}}
    <div class="dash-card">
        <div class="section-title">Distribusi per Seri</div>
        @foreach($seriCount as $item)
        <div class="bar-item">
            <div class="bar-header">
                <span class="bar-name">{{ $item->seri }}</span>
                <span class="bar-count">{{ $item->jumlah }} motor</span>
            </div>
            <div class="bar-track">
                <div class="bar-fill" style="width: {{ ($item->jumlah / $totalMotor) * 100 }}%"></div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Distribusi per Tahun --}}
    <div class="dash-card">
        <div class="section-title">Distribusi per Tahun</div>
        @foreach($tahunCount as $item)
        <div class="bar-item">
            <div class="bar-header">
                <span class="bar-name">{{ $item->tahun }}</span>
                <span class="bar-count">{{ $item->jumlah }} motor</span>
            </div>
            <div class="bar-track">
                <div class="bar-fill" style="width: {{ ($item->jumlah / $totalMotor) * 100 }}%"></div>
            </div>
        </div>
        @endforeach
    </div>

</div>

{{-- Motor Terbaru + Quick Actions --}}
<div class="dash-grid">

    {{-- Motor Terbaru --}}
    <div class="dash-card">
        <div class="section-title">
            Motor Terbaru Ditambahkan
            <a href="{{ route('motors.index') }}" style="color:var(--green);text-decoration:none;font-size:0.78rem">Lihat Semua →</a>
        </div>
        <table class="recent-table">
            <thead>
                <tr>
                    <th>Motor</th>
                    <th>Seri</th>
                    <th>Harga</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($motorTerbaru as $motor)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:0.85rem">{{ $motor->nama_motor }}</div>
                        <div style="font-size:0.75rem;color:var(--muted)">{{ $motor->tahun }} &bull; {{ $motor->cc }}cc</div>
                    </td>
                    <td>
                        <span style="background:rgba(57,255,20,0.1);color:var(--green);padding:2px 8px;border-radius:2px;font-size:0.72rem;font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">
                            {{ $motor->seri }}
                        </span>
                    </td>
                    <td style="font-size:0.82rem;color:var(--muted)">{{ $motor->harga_format }}</td>
                    <td>
                        <a href="{{ route('motors.show', $motor) }}" style="color:var(--green);text-decoration:none;font-size:0.78rem">→</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Quick Actions --}}
    <div class="dash-card">
        <div class="section-title">Aksi Cepat</div>
        <div class="actions-grid">
            <a href="{{ route('motors.create') }}" class="action-card">
                <div class="action-icon">➕</div>
                <span class="action-label">Tambah Motor</span>
            </a>
            <a href="{{ route('motors.index') }}" class="action-card">
                <div class="action-icon">📋</div>
                <span class="action-label">Lihat Katalog</span>
            </a>
            <a href="{{ route('motors.index') }}?seri=Ninja" class="action-card">
                <div class="action-icon">🏁</div>
                <span class="action-label">Ninja Series</span>
            </a>
            <a href="{{ route('motors.index') }}?seri=Z" class="action-card">
                <div class="action-icon">⚡</div>
                <span class="action-label">Z Series</span>
            </a>
        </div>

        <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
            <div class="section-title" style="margin-bottom:0.75rem">Ringkasan</div>
            <div style="display:flex;flex-direction:column;gap:10px">
                <div style="display:flex;justify-content:space-between;font-size:0.85rem">
                    <span style="color:var(--muted)">Rata-rata Harga</span>
                    <span>Rp {{ number_format($avgHarga, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.85rem">
                    <span style="color:var(--muted)">Rata-rata CC</span>
                    <span>{{ number_format($avgCC, 0) }} cc</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.85rem">
                    <span style="color:var(--muted)">Tenaga Min / Max</span>
                    <span>{{ $minHP }} / {{ $maxHP }} HP</span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
