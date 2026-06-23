<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — RustDesk Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg: #0f1117; --surface: #1a1d27; --surface2: #22263a;
            --border: #2a2f45; --text: #e2e8f0; --muted: #64748b;
            --accent: #6366f1; --accent-h: #818cf8; --red: #ef4444;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        .logo {
            text-align: center;
            margin-bottom: 36px;
        }
        .logo-icon {
            width: 56px; height: 56px;
            background: var(--accent);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 26px;
            margin-bottom: 12px;
        }
        .logo h1 { font-size: 22px; font-weight: 700; }
        .logo p  { color: var(--muted); font-size: 14px; margin-top: 4px; }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
        }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 500; color: var(--muted); margin-bottom: 7px; }
        input {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            padding: 11px 14px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.15s;
        }
        input:focus { outline: none; border-color: var(--accent); }
        .remember {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--muted);
            margin-bottom: 22px;
        }
        .remember input { width: auto; }
        .btn-login {
            width: 100%;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s;
        }
        .btn-login:hover { background: var(--accent-h); }
        .alert-error {
            background: #dc262622;
            border: 1px solid #dc262644;
            color: #f87171;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="logo">
        <div class="logo-icon">🖥</div>
        <h1>RD Monitor</h1>
        <p>RustDesk Screen Dashboard</p>
    </div>

    <div class="card">
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="owner@company.com"
                       required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       placeholder="••••••••" required>
            </div>
            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" style="margin:0;color:var(--muted)">Remember me</label>
            </div>
            <button type="submit" class="btn-login">Sign In →</button>
        </form>
    </div>
</div>
</body>
</html>