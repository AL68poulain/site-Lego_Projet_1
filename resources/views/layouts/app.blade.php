<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LEGO Star Wars — @yield('title', 'Catalogue')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0a0a1a;
            color: #e0e0e0;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        nav {
            background: linear-gradient(90deg, #1a1a2e, #16213e);
            border-bottom: 2px solid #f5c518;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand { font-size: 1.4rem; font-weight: 800; color: #f5c518; text-decoration: none; letter-spacing: 1px; }
        .nav-brand span { color: #fff; }
        .nav-links { display: flex; align-items: center; gap: 1.5rem; }
        .nav-links a { color: #ccc; text-decoration: none; font-size: .95rem; transition: color .2s; }
        .nav-links a:hover, .nav-links a.active { color: #f5c518; }

        /* ── Buttons ── */
        .btn { padding: .5rem 1.2rem; border-radius: 6px; border: none; cursor: pointer; font-size: .9rem; text-decoration: none; display: inline-block; transition: opacity .2s; }
        .btn:hover { opacity: .85; }
        .btn-primary  { background: #f5c518; color: #000; font-weight: 700; }
        .btn-outline  { background: transparent; border: 1px solid #f5c518; color: #f5c518; }
        .btn-danger   { background: #c0392b; color: #fff; }
        .btn-success  { background: #27ae60; color: #fff; }
        .btn-gray     { background: #2a2a4a; color: #ccc; border: 1px solid #3a3a5a; }
        .btn-sm       { padding: .3rem .8rem; font-size: .8rem; }

        /* ── Layout ── */
        main { max-width: 1300px; margin: 0 auto; padding: 2rem 1rem; }

        /* ── Cards sets ── */
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.5rem; }
        .card { background: #16213e; border-radius: 12px; overflow: hidden; border: 1px solid #2a2a4a; transition: transform .2s, border-color .2s; }
        .card:hover { transform: translateY(-4px); border-color: #f5c518; }
        .card img { width: 100%; height: 180px; object-fit: contain; background: #fff; padding: .5rem; }
        .card-body { padding: 1rem; }
        .card-title { font-size: 1rem; font-weight: 600; margin-bottom: .4rem; }
        .card-sub   { font-size: .8rem; color: #999; margin-bottom: .8rem; }
        .card-actions { display: flex; gap: .4rem; margin-top: .8rem; }

        /* ── Badges ── */
        .badge         { display: inline-block; padding: .2rem .6rem; border-radius: 20px; font-size: .75rem; font-weight: 600; }
        .badge-year    { background: #0f3460; color: #7ec8e3; }
        .badge-parts   { background: #1a472a; color: #7dde92; }
        .badge-theme   { background: #3a1a4a; color: #c97de3; }

        /* ── Stars ── */
        .stars { display: flex; gap: 2px; }
        .star  { font-size: 1.1rem; color: #444; cursor: pointer; transition: color .1s; }
        .star.filled, .star:hover, .star:hover ~ .star { color: #f5c518; }
        .stars:hover .star { color: #f5c518; }
        .stars .star:hover ~ .star { color: #444; }

        /* ── Alerts ── */
        .alert         { padding: .8rem 1.2rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: #1a472a; color: #7dde92; border: 1px solid #2d6a4f; }
        .alert-error   { background: #4a1a1a; color: #f08080; border: 1px solid #c0392b; }

        /* ── Forms ── */
        .form-card { background: #16213e; border: 1px solid #2a2a4a; border-radius: 12px; padding: 2rem; max-width: 480px; margin: 4rem auto; }
        .form-card h1 { font-size: 1.6rem; color: #f5c518; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: .4rem; font-size: .9rem; color: #ccc; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; padding: .7rem 1rem;
            background: #0f3460; border: 1px solid #2a2a4a;
            border-radius: 8px; color: #fff; font-size: .95rem; font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: #f5c518; }
        .form-error { color: #f08080; font-size: .82rem; margin-top: .3rem; }

        /* ── Filters ── */
        .filters {
            background: #16213e; border: 1px solid #2a2a4a; border-radius: 12px;
            padding: 1.2rem 1.5rem; margin-bottom: 1.5rem;
        }
        .filters-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; align-items: end; }
        .filter-group label { display: block; font-size: .8rem; color: #999; margin-bottom: .3rem; }
        .filter-group input, .filter-group select {
            width: 100%; padding: .5rem .8rem;
            background: #0a0a1a; border: 1px solid #2a2a4a; border-radius: 6px; color: #fff; font-size: .85rem;
        }

        /* ── Search ── */
        .search-bar { display: flex; gap: .8rem; margin-bottom: 1rem; }
        .search-bar input { flex: 1; padding: .7rem 1rem; background: #16213e; border: 1px solid #2a2a4a; border-radius: 8px; color: #fff; font-size: .95rem; }
        .search-bar input:focus { outline: none; border-color: #f5c518; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: .4rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap; list-style: none; padding: 0; }
        .pagination .page-item { display: block; }
        .pagination .page-item .page-link {
            display: block;
            padding: .4rem .9rem;
            border-radius: 6px;
            background: #16213e;
            border: 1px solid #2a2a4a;
            color: #ccc;
            text-decoration: none;
            font-size: .85rem;
            line-height: 1.4;
            white-space: nowrap;
            transition: border-color .2s, color .2s;
        }
        .pagination .page-item .page-link:hover { border-color: #f5c518; color: #f5c518; }
        .pagination .page-item.active .page-link { background: #f5c518; color: #000; border-color: #f5c518; font-weight: 700; }
        .pagination .page-item.disabled .page-link { opacity: .4; pointer-events: none; }

        /* ── Page header ── */
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
        .page-header h1 { font-size: 1.8rem; color: #f5c518; }

        /* ── Avatar ── */
        .avatar {
            border-radius: 50%; background: linear-gradient(135deg, #f5c518, #e55d00);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #000; flex-shrink: 0; overflow: hidden;
        }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* ── User cards ── */
        .user-list { display: flex; flex-direction: column; gap: 1rem; }
        .user-card { background: #16213e; border: 1px solid #2a2a4a; border-radius: 12px; padding: 1.2rem 1.5rem; display: flex; align-items: center; justify-content: space-between; transition: border-color .2s; gap: 1rem; flex-wrap: wrap; }
        .user-card:hover { border-color: #f5c518; }
        .user-info { display: flex; align-items: center; gap: 1rem; }

        /* ── Comments ── */
        .comment { background: #0f1e3a; border: 1px solid #2a2a4a; border-radius: 10px; padding: 1rem; margin-bottom: .8rem; }
        .comment-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: .5rem; }
        .comment-author { display: flex; align-items: center; gap: .6rem; font-weight: 600; font-size: .9rem; }
        .comment-date { font-size: .78rem; color: #666; }

        /* ── Tabs ── */
        .tabs { display: flex; gap: 0; margin-bottom: 1.5rem; border-bottom: 2px solid #2a2a4a; }
        .tab { padding: .7rem 1.5rem; cursor: pointer; color: #999; font-size: .95rem; text-decoration: none; border-bottom: 2px solid transparent; margin-bottom: -2px; transition: color .2s, border-color .2s; }
        .tab.active, .tab:hover { color: #f5c518; border-bottom-color: #f5c518; }

        /* ── Top sets ── */
        .top-list { display: flex; flex-direction: column; gap: .6rem; }
        .top-item { display: flex; align-items: center; gap: 1rem; background: #16213e; border: 1px solid #2a2a4a; border-radius: 10px; padding: .8rem 1rem; }
        .top-rank { font-size: 1.2rem; font-weight: 800; color: #f5c518; width: 28px; text-align: center; flex-shrink: 0; }
        .top-img  { width: 56px; height: 42px; object-fit: contain; background: #fff; border-radius: 6px; flex-shrink: 0; }
        .top-info { flex: 1; min-width: 0; }
        .top-name { font-size: .9rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .top-meta { font-size: .78rem; color: #999; }

        /* ── Profile ── */
        .profile-header { display: flex; align-items: center; gap: 1.5rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .profile-stats  { display: flex; gap: 2rem; flex-wrap: wrap; }
        .stat { text-align: center; }
        .stat-value { font-size: 1.4rem; font-weight: 800; color: #f5c518; }
        .stat-label { font-size: .8rem; color: #999; }

        /* ── Empty ── */
        .empty-state { text-align: center; padding: 4rem 1rem; color: #666; }
        .empty-state .icon { font-size: 4rem; margin-bottom: 1rem; }
        .empty-state p { margin-bottom: 1.5rem; }

        /* ── Section title ── */
        .section-title { font-size: 1.2rem; font-weight: 700; color: #f5c518; margin-bottom: 1rem; padding-bottom: .5rem; border-bottom: 1px solid #2a2a4a; }
    </style>
</head>
<body>
<nav>
    <a href="/catalogue" class="nav-brand">🧱 LEGO <span>Star Wars</span></a>
    <div class="nav-links">
        <a href="/catalogue"   class="{{ request()->is('catalogue*') ? 'active' : '' }}">Catalogue</a>
        @auth
            <a href="/favoris"    class="{{ request()->is('favoris*') ? 'active' : '' }}">⭐ Favoris</a>
            <a href="/collection" class="{{ request()->is('collection*') ? 'active' : '' }}">📦 Collection</a>
            <a href="/communaute" class="{{ request()->is('communaute*') ? 'active' : '' }}">👥 Communauté</a>
            <a href="/profil/{{ Auth::id() }}" class="{{ request()->is('profil*') ? 'active' : '' }}" style="display:flex;align-items:center;gap:.5rem">
                <span>{{ Auth::user()->name }}</span>
            </a>
            <form action="/logout" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Déconnexion</button>
            </form>
        @else
            <a href="/login"    class="btn btn-outline btn-sm">Connexion</a>
            <a href="/register" class="btn btn-primary btn-sm">Inscription</a>
        @endauth
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
