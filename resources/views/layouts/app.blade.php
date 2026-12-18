<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PetCare') - PetCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #eef3f1; --surface: #ffffff; --ink: #13231d; --muted: #5b6b64;
            --line: #d5e0db; --pine: #1e6b57; --pine-dark: #14503f; --pine-soft: #dcefe8;
            --late: #b3261e; --late-soft: #fbe4e2; --soon: #8a5a00; --soon-soft: #fdefc9;
            --ok: #2e7d4f; --ok-soft: #dff1e5; --shadow: 0 1px 2px rgba(19,35,29,.06), 0 6px 18px rgba(19,35,29,.05);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Figtree', system-ui, sans-serif; background: var(--bg); color: var(--ink); line-height: 1.55; min-height: 100vh; }
        h1, h2, h3, .brand { font-family: 'Bricolage Grotesque', 'Figtree', system-ui, sans-serif; font-weight: 700; line-height: 1.2; }
        a { color: var(--pine-dark); }
        :focus-visible { outline: 3px solid var(--pine); outline-offset: 2px; }

        .topbar { background: var(--surface); border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 10; }
        .topbar-in { max-width: 1040px; margin: 0 auto; padding: 10px 20px; display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
        .brand { font-size: 22px; color: var(--pine-dark); text-decoration: none; margin-right: auto; display: flex; align-items: center; gap: 8px; }
        .brand svg { color: var(--pine); }
        .nav { display: flex; gap: 4px; flex-wrap: wrap; }
        .nav a { text-decoration: none; font-weight: 500; color: var(--muted); padding: 7px 12px; border-radius: 8px; }
        .nav a:hover { background: var(--pine-soft); color: var(--ink); }
        .nav a.on { background: var(--pine-soft); color: var(--pine-dark); }

        .wrap { max-width: 1040px; margin: 0 auto; padding: 28px 20px 64px; }
        .head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .head h1 { font-size: 28px; }
        .sub { color: var(--muted); }
        .back { display: inline-block; margin-bottom: 14px; text-decoration: none; font-weight: 500; }

        .btn { display: inline-block; padding: 9px 16px; border: 1px solid transparent; border-radius: 8px; font: 600 14px 'Figtree', sans-serif; cursor: pointer; text-decoration: none; background: var(--pine); color: #fff; }
        .btn:hover { background: var(--pine-dark); }
        .btn.ghost { background: transparent; color: var(--ink); border-color: var(--line); }
        .btn.ghost:hover { background: var(--pine-soft); }
        .btn.danger { background: transparent; color: var(--late); border-color: #e7b5b1; }
        .btn.danger:hover { background: var(--late-soft); }
        .btn.sm { padding: 6px 12px; font-size: 13px; }
        .btn.lg { padding: 13px 24px; font-size: 16px; border-radius: 10px; }

        .alert { padding: 11px 14px; border-radius: 8px; background: var(--ok-soft); color: #1d5a37; margin-bottom: 18px; border: 1px solid #b9dfc6; }
        .errors { padding: 11px 14px; border-radius: 8px; background: var(--late-soft); color: var(--late); margin-bottom: 18px; border: 1px solid #efbcb8; }
        .errors ul { margin-left: 18px; }

        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 28px; }
        .stat { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; box-shadow: var(--shadow); }
        .stat span { font-size: 14px; color: var(--muted); }
        .stat b { display: block; font: 700 32px 'Bricolage Grotesque', sans-serif; }
        .stat.late b { color: var(--late); } .stat.soon b { color: var(--soon); }

        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .toolbar input, .toolbar select { flex: 1 1 160px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #b9c9c2; border-radius: 8px; font: 400 15px 'Figtree', sans-serif; background: #fff; color: var(--ink); }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 16px; }
        .pet { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 16px; display: flex; flex-direction: column; gap: 12px; box-shadow: var(--shadow); }
        .pet-top { display: flex; gap: 14px; align-items: center; }
        .ava { width: 56px; height: 56px; border-radius: 50%; background: var(--pine-soft); color: var(--pine-dark); display: flex; align-items: center; justify-content: center; font: 700 24px 'Bricolage Grotesque', sans-serif; overflow: hidden; flex: none; }
        .ava img { width: 100%; height: 100%; object-fit: cover; }
        .pet h3 { font-size: 19px; }
        .meta { color: var(--muted); font-size: 14px; }
        .tag { display: inline-block; font-size: 13px; font-weight: 600; padding: 3px 10px; border-radius: 999px; background: #edf0ee; color: var(--muted); }
        .tag.terlambat { background: var(--late-soft); color: var(--late); }
        .tag.segera { background: var(--soon-soft); color: var(--soon); }
        .tag.aman { background: var(--ok-soft); color: var(--ok); }
        .tag.info { background: var(--pine-soft); color: var(--pine-dark); }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: auto; }

        .panel { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 22px; max-width: 640px; box-shadow: var(--shadow); }
        .panel.full { max-width: none; }
        .panel.narrow { max-width: 420px; margin: 24px auto; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
        .field small { color: var(--muted); }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .detail dt { color: var(--muted); font-size: 13px; margin-top: 12px; }
        .detail dd { font-size: 16px; }
        .empty { background: var(--surface); border: 1px dashed #b9c9c2; border-radius: 12px; padding: 36px 20px; text-align: center; color: var(--muted); }
        .pager { display: flex; justify-content: space-between; align-items: center; margin-top: 22px; color: var(--muted); font-size: 14px; }

        .cols { display: grid; grid-template-columns: 320px 1fr; gap: 18px; align-items: start; }
        .log { border-top: 1px solid var(--line); padding: 14px 0; }
        .log:first-of-type { border-top: 0; }
        .log-top { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; align-items: center; }
        .log p { margin-top: 4px; }
        .inline { display: inline; }
        .section-title { font-size: 20px; margin: 26px 0 12px; }
        .section-title:first-child { margin-top: 0; }
        .row { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 12px 16px; display: flex; gap: 14px; align-items: center; margin-bottom: 10px; box-shadow: var(--shadow); }
        .row .when { min-width: 74px; text-align: center; font: 700 15px 'Bricolage Grotesque', sans-serif; }
        .row .when small { display: block; font: 500 12px 'Figtree', sans-serif; color: var(--muted); }
        .row .grow { flex: 1; min-width: 0; }

        .hero { padding: 36px 0 12px; display: grid; grid-template-columns: 1.15fr .85fr; gap: 36px; align-items: center; }
        .hero h1 { font-size: 46px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 14px; }
        .hero p.lead { font-size: 18px; color: var(--muted); margin-bottom: 24px; max-width: 520px; }
        .hero .cta { display: flex; gap: 10px; flex-wrap: wrap; }
        .tagcard { background: var(--surface); border: 1px solid var(--line); border-radius: 18px; padding: 22px; box-shadow: var(--shadow); transform: rotate(2deg); }
        .tagcard .hole { width: 14px; height: 14px; border-radius: 50%; background: var(--bg); border: 1px solid var(--line); margin: 0 auto 14px; }
        .feats { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 14px; margin-top: 40px; }
        .feat { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 18px; }
        .feat h3 { font-size: 18px; margin-bottom: 4px; }
        .foot { text-align: center; color: var(--muted); font-size: 13px; padding: 24px 20px; }

        @media (max-width: 760px) {
            .cols, .hero { grid-template-columns: 1fr; }
            .hero h1 { font-size: 34px; }
            .tagcard { transform: none; }
        }
        @media (max-width: 560px) { .two { grid-template-columns: 1fr; } .head h1 { font-size: 24px; } .row { flex-wrap: wrap; } }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-in">
            <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('home') }}">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><ellipse cx="5" cy="11" rx="2.1" ry="2.8"/><ellipse cx="9.3" cy="6" rx="2.1" ry="2.8"/><ellipse cx="14.7" cy="6" rx="2.1" ry="2.8"/><ellipse cx="19" cy="11" rx="2.1" ry="2.8"/><path d="M12 11c-3.2 0-6 3.1-6 5.7 0 1.7 1.3 2.8 3 2.8 1.2 0 2-.5 3-.5s1.8.5 3 .5c1.7 0 3-1.1 3-2.8 0-2.6-2.8-5.7-6-5.7z"/></svg>
                PetCare
            </a>
            @auth
                <nav class="nav" aria-label="Menu utama">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Ringkasan</a>
                    <a href="{{ route('hewan.index') }}" class="{{ request()->routeIs('hewan.*', 'riwayat.*') ? 'on' : '' }}">Hewan saya</a>
                    <a href="{{ route('pengingat') }}" class="{{ request()->routeIs('pengingat') ? 'on' : '' }}">Pengingat</a>
                    <a href="{{ route('profil.edit') }}" class="{{ request()->routeIs('profil.*') ? 'on' : '' }}">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</a>
                </nav>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn ghost sm">Keluar</button>
                </form>
            @else
                <nav class="nav" aria-label="Menu utama">
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'on' : '' }}">Masuk</a>
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'on' : '' }}">Daftar</a>
                </nav>
            @endauth
        </div>
    </header>

    <main class="wrap">
        @if (session('success'))
            <div class="alert" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="errors" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    <footer class="foot">PetCare, tugas UAS Pemrograman Web, UIN Ar-Raniry</footer>
</body>
</html>
