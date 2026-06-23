<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RustDesk Monitor')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --bg:       #f8f9fa;
        --surface:  #ffffff;
        --surface2: #f3f4f6;
        --border:   #e5e7eb;
        --text:     #1f2937;
        --muted:    #6b7280;
        --accent:   #3b82f6;
        --accent-h: #2563eb;
        --green:    #10b981;
        --red:      #ef4444;
        --yellow:   #f59e0b;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--bg);
        color: var(--text);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* Navbar */
    .navbar {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        padding: 0 24px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 18px;
        color: var(--accent);
        text-decoration: none;
    }
    .logo-icon {
        width: 32px; height: 32px;
        background: var(--accent);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
        color: white;
    }
    .navbar-nav {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .nav-link {
        color: var(--muted);
        text-decoration: none;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.15s;
    }
    .nav-link:hover, .nav-link.active {
        background: var(--surface2);
        color: var(--accent);
    }
    .navbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .user-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        background: var(--surface2);
        border-radius: 8px;
        font-size: 13px;
    }
    .role-tag {
        font-size: 11px;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .role-tag.owner   { background: #7c3aed15; color: #7c3aed; }
    .role-tag.manager { background: #0369a115; color: #0369a1; }

    .btn-logout {
        background: transparent;
        border: 1px solid var(--border);
        color: var(--muted);
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-logout:hover { border-color: var(--red); color: var(--red); }

    /* Main */
    .main { flex: 1; padding: 24px; }

    /* Alerts */
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .alert-success { background: #d1fae5; border: 1px solid #10b98133; color: #065f46; }
    .alert-error   { background: #fee2e2; border: 1px solid #ef444433; color: #7f1d1d; }

    /* Card */
    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: all 0.15s;
        text-decoration: none;
    }
    .btn-primary  { background: var(--accent); color: white; }
    .btn-primary:hover  { background: var(--accent-h); }
    .btn-danger   { background: #fee2e2; color: var(--red); border: 1px solid #fecaca; }
    .btn-danger:hover   { background: var(--red); color: white; }
    .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
    .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }
    .btn-sm { padding: 5px 10px; font-size: 12px; }

    /* Table */
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th { padding: 10px 14px; text-align: left; color: var(--muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); background: var(--surface2); }
    td { padding: 12px 14px; border-bottom: 1px solid var(--border); }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: var(--surface2); }

    /* Forms */
    .form-group { margin-bottom: 16px; }
    label { display: block; font-size: 13px; font-weight: 500; color: var(--muted); margin-bottom: 6px; }
    input, select, textarea {
        width: 100%;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 7px;
        color: var(--text);
        padding: 9px 12px;
        font-size: 14px;
        font-family: inherit;
        transition: border-color 0.15s;
    }
    input:focus, select:focus { outline: none; border-color: var(--accent); }
    .form-error { color: var(--red); font-size: 12px; margin-top: 4px; }

    /* Status dots */
    .dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
    .dot-green { background: var(--green); }
    .dot-red   { background: var(--red); }

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.3);
        z-index: 200;
        align-items: center;
        justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .modal-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 20px;
    }
    .modal-title { font-size: 16px; font-weight: 600; }
    .modal-close {
        background: none; border: none; color: var(--muted);
        font-size: 20px; cursor: pointer; line-height: 1;
    }
    .modal-close:hover { color: var(--text); }

    /* Page header */
    .page-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 24px;
    }
    .page-title { font-size: 22px; font-weight: 700; color: var(--text); }
    .page-sub   { color: var(--muted); font-size: 14px; margin-top: 2px; }

    /* Badge */
    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 8px; border-radius: 5px; font-size: 12px; font-weight: 500;
    }
    .badge-green  { background: #dcfce7; color: #166534; }
    .badge-red    { background: #fee2e2; color: #991b1b; }
    .badge-purple { background: #f3e8ff; color: #6b21a8; }
    .badge-blue   { background: #dbeafe; color: #1e40af; }

    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
    .pulse { animation: pulse 2s infinite; }
</style>
    @stack('styles')
</head>
<body>

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <div class="logo-icon">🖥</div>
        RD Monitor
    </a>

    <div class="navbar-nav">
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        @if(auth()->user()->isOwner())
        <a href="{{ route('teams.index') }}"
           class="nav-link {{ request()->routeIs('teams.*') ? 'active' : '' }}">
            👥 Teams
        </a>
        <a href="{{ route('managers.index') }}"
           class="nav-link {{ request()->routeIs('managers.*') ? 'active' : '' }}">
            🧑‍💼 Managers
        </a>
        <a href="{{ route('devices.index') }}"
           class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}">
            💻 Devices
        </a>
        @endif
    </div>

    <div class="navbar-right">
        <div class="user-badge">
            <span>{{ auth()->user()->name }}</span>
            <span class="role-tag {{ auth()->user()->role }}">{{ auth()->user()->role }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="main">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>