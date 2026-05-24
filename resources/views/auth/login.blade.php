<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — KawasakiMoto Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --green:  #39FF14;
            --green-dim: #2bcc0f;
            --black:  #0a0a0a;
            --dark:   #111111;
            --card:   #161616;
            --border: #242424;
            --muted:  #555555;
            --white:  #f0f0f0;
            --danger: #ff3b30;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--black);
            color: var(--white);
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            background: var(--dark);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 40% at 20% 80%, rgba(57,255,20,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 80% 20%, rgba(57,255,20,0.04) 0%, transparent 60%);
            pointer-events: none;
        }

        .left-bg-text {
            position: absolute;
            bottom: -40px;
            left: -20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 11rem;
            color: rgba(57,255,20,0.04);
            letter-spacing: -0.02em;
            line-height: 1;
            pointer-events: none;
            user-select: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
        }

        .brand-hex {
            width: 44px;
            height: 44px;
            background: var(--green);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-k {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 22px;
            color: var(--black);
            line-height: 1;
        }

        .brand-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.6rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .brand-name span { color: var(--green); }

        .hero-text { position: relative; }

        .hero-text h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            line-height: 0.95;
            margin-bottom: 1.25rem;
        }

        .hero-text h1 .accent { color: var(--green); }

        .hero-text p {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 380px;
        }

        .spec-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 1.5rem;
        }

        .pill {
            background: rgba(57,255,20,0.08);
            border: 1px solid rgba(57,255,20,0.2);
            color: var(--green);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 2px;
        }

        .left-footer {
            color: var(--muted);
            font-size: 0.75rem;
            position: relative;
        }

        /* ── RIGHT PANEL (FORM) ── */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: var(--black);
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .login-box h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }

        .login-box p {
            color: var(--muted);
            font-size: 0.85rem;
            margin-bottom: 2.5rem;
        }

        .form-group { margin-bottom: 1.25rem; }

        label {
            display: block;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 4px;
            color: var(--white);
            padding: 12px 16px;
            font-family: 'Barlow', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(57,255,20,0.08);
        }

        .is-invalid { border-color: var(--danger) !important; }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.78rem;
            margin-top: 5px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.75rem;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--green);
            cursor: pointer;
        }

        .remember-row label {
            margin: 0;
            font-size: 0.82rem;
            color: var(--muted);
            cursor: pointer;
            letter-spacing: 0;
            text-transform: none;
            font-family: 'Barlow', sans-serif;
            font-weight: 400;
        }

        .btn-login {
            width: 100%;
            background: var(--green);
            color: var(--black);
            border: none;
            border-radius: 4px;
            padding: 14px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-login:hover { background: var(--green-dim); }
        .btn-login:active { transform: scale(0.99); }

        .alert-error {
            background: rgba(255,59,48,0.08);
            border: 1px solid rgba(255,59,48,0.3);
            border-left: 3px solid var(--danger);
            color: var(--danger);
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 2rem 0 1.5rem;
        }

        .login-footer {
            text-align: center;
            color: var(--muted);
            font-size: 0.78rem;
        }

        .login-footer span { color: var(--green); }

        /* Mobile */
        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
        }
    </style>
</head>
<body>

{{-- Left Branding Panel --}}
<div class="left-panel">
    <div class="brand">
        <div class="brand-hex"><span class="brand-k">K</span></div>
        <span class="brand-name">Kawasaki<span>Moto</span></span>
    </div>

    <div class="hero-text">
        <h1>Motor<br><span class="accent">Sport</span><br>Terbaik</h1>
        <p>Kelola katalog motor sport Kawasaki — dari Ninja ZX-10R hingga Z400, semua dalam satu dashboard.</p>
        <div class="spec-pills">
            <span class="pill">Ninja Series</span>
            <span class="pill">Z Series</span>
            <span class="pill">Versys</span>
            <span class="pill">W Series</span>
            <span class="pill">CRUD Lengkap</span>
        </div>
    </div>

    <div class="left-footer">
        &copy; {{ date('Y') }} KawasakiMoto &bull; Tugas PBW MVC Laravel
    </div>

    <div class="left-bg-text">KWS</div>
</div>

{{-- Right Login Panel --}}
<div class="right-panel">
    <div class="login-box">
        <h2>Admin <span style="color:var(--green)">Login</span></h2>
        <p>Masuk untuk mengelola katalog motor</p>

        @if ($errors->any())
            <div class="alert-error">
                Email atau password salah. Silakan coba lagi.
            </div>
        @endif

        @if (session('status'))
            <div style="background:rgba(57,255,20,0.08);border:1px solid rgba(57,255,20,0.3);color:var(--green);padding:12px 16px;border-radius:4px;font-size:0.85rem;margin-bottom:1.5rem;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@kawasaki.com"
                    autocomplete="email" autofocus
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">Masuk ke Dashboard</button>
        </form>

        <hr class="divider">

        <div class="login-footer">
            &copy; {{ date('Y') }} <span>KawasakiMoto</span> &bull; Abdi Dzil Ikram &bull; 2408107010024
        </div>
    </div>
</div>

</body>
</html>
