<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KawasakiMoto') — Kawasaki Sport Catalog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --green:     #39FF14;
            --green-dim: #2bcc0f;
            --black:     #0a0a0a;
            --dark:      #111111;
            --card:      #181818;
            --border:    #2a2a2a;
            --muted:     #555555;
            --white:     #f0f0f0;
            --danger:    #ff3b30;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--black);
            color: var(--white);
            font-family: 'Barlow', sans-serif;
            font-weight: 400;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        nav {
            background: var(--dark);
            border-bottom: 2px solid var(--green);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-brand .logo-mark {
            width: 36px;
            height: 36px;
            background: var(--green);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-brand .logo-k {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 18px;
            color: var(--black);
            line-height: 1;
        }

        .nav-brand .brand-text {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
            letter-spacing: 0.08em;
            color: var(--white);
            text-transform: uppercase;
        }

        .nav-brand .brand-text span { color: var(--green); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-user {
            color: var(--muted);
            font-size: 0.85rem;
        }

        .nav-link {
            color: var(--white);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 6px 12px;
            border: 1px solid var(--border);
            border-radius: 4px;
            transition: all 0.2s;
        }

        .nav-link:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .nav-link.danger { border-color: var(--danger); color: var(--danger); }
        .nav-link.danger:hover { background: var(--danger); color: var(--white); }

        /* ── MAIN CONTENT ── */
        main {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2.5rem 2rem;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 14px 20px;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(57, 255, 20, 0.08);
            border-color: var(--green);
            color: var(--green);
        }

        .alert-danger {
            background: rgba(255, 59, 48, 0.08);
            border-color: var(--danger);
            color: var(--danger);
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: clamp(2rem, 5vw, 3.5rem);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            line-height: 1;
        }

        .page-header h1 span { color: var(--green); }

        .page-header p {
            color: var(--muted);
            font-size: 0.9rem;
            margin-top: 6px;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 4px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--green);
            color: var(--black);
        }

        .btn-primary:hover { background: var(--green-dim); }

        .btn-outline {
            background: transparent;
            color: var(--white);
            border: 1px solid var(--border);
        }

        .btn-outline:hover { border-color: var(--green); color: var(--green); }

        .btn-danger {
            background: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .btn-danger:hover { background: var(--danger); color: var(--white); }

        .btn-sm { padding: 6px 14px; font-size: 0.8rem; }

        /* ── CARDS ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            transition: border-color 0.2s, transform 0.2s;
        }

        .card:hover {
            border-color: var(--green);
            transform: translateY(-2px);
        }

        /* ── FORM ELEMENTS ── */
        .form-group { margin-bottom: 1.25rem; }

        label {
            display: block;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
        }

        input, select, textarea {
            width: 100%;
            background: var(--dark);
            border: 1px solid var(--border);
            border-radius: 4px;
            color: var(--white);
            padding: 10px 14px;
            font-family: 'Barlow', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--green);
        }

        select option { background: var(--dark); }

        textarea { resize: vertical; min-height: 100px; }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 4px;
        }

        .is-invalid { border-color: var(--danger) !important; }

        /* ── TABLE ── */
        table { width: 100%; border-collapse: collapse; }

        th {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(57,255,20,0.03); }

        /* ── BADGE ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .badge-green { background: rgba(57,255,20,0.15); color: var(--green); border: 1px solid rgba(57,255,20,0.3); }
        .badge-gray  { background: rgba(255,255,255,0.08); color: var(--muted); border: 1px solid var(--border); }

        /* ── PAGINATION ── */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 2.5rem;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 4px;
            font-size: 0.85rem;
            text-decoration: none;
            border: 1px solid var(--border);
            color: var(--white);
            transition: all 0.2s;
        }

        .pagination a:hover { border-color: var(--green); color: var(--green); }
        .pagination .active span { background: var(--green); color: var(--black); border-color: var(--green); font-weight: 700; }
        .pagination .disabled span { opacity: 0.3; cursor: not-allowed; }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            padding: 2rem;
            color: var(--muted);
            font-size: 0.8rem;
            border-top: 1px solid var(--border);
            margin-top: 4rem;
        }

        footer span { color: var(--green); }

        /* ── GRID ── */
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('motors.index') }}" class="nav-brand">
        <div class="logo-mark"><span class="logo-k">K</span></div>
        <span class="brand-text">Kawasaki<span>Moto</span></span>
    </a>
    <div class="nav-right">
        @auth
            <span class="nav-user">{{ Auth::user()->name }}</span>
            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('motors.index') }}" class="nav-link">Katalog</a>
            <a href="{{ route('motors.create') }}" class="nav-link">+ Tambah</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="nav-link danger" style="background:none; cursor:pointer; font-family:inherit">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">✕ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} <span>KawasakiMoto</span> — Tugas PBW &bull; Abdi Dzil Ikram &bull; 2408107010024
</footer>

@stack('scripts')
</body>
</html>
