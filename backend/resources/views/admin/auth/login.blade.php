<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — KapItBangon CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <style>
        :root { --cream:#fff8ec; --navy:#14306a; --red:#e5483a; --gold:#ffbf2f; --ink:#1a2d57; --muted:#5d6a8a; --line:#f0dcc0; }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--navy); color: var(--ink); min-height: 100vh; display: grid; place-items: center; padding: 20px; }
        .login-card { background: var(--cream); border-radius: 12px; padding: 44px 38px; width: 100%; max-width: 400px; }
        .login-brand { text-align: center; margin-bottom: 28px; }
        .login-brand .flower { display: inline-grid; place-items: center; width: 48px; height: 48px; background: rgba(229,72,58,.15); border-radius: 50%; font-size: 28px; color: var(--red); margin-bottom: 10px; }
        .login-brand h1 { font-family: 'DM Sans'; font-size: 22px; font-weight: 800; color: var(--navy); letter-spacing: -.5px; }
        .login-brand p { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 11px 14px; border: 1px solid var(--line); border-radius: 4px; font: inherit; font-size: 14px; background: #fff; }
        .form-control:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(20,48,106,.08); }
        .form-check { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 13px; }
        .form-check input { width: 16px; height: 16px; accent-color: var(--red); }
        .btn { display: block; width: 100%; padding: 12px; border: none; border-radius: 4px; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-red { background: var(--red); color: #fff; }
        .btn-red:hover { background: #c9372b; }
        .error-box { background: #fee2e2; border: 1px solid #fecaca; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px; font-size: 13px; color: #991b1b; }
        .flash-success { background: #dcfce7; border: 1px solid #bbf7d0; border-radius: 6px; padding: 10px 14px; margin-bottom: 16px; font-size: 13px; color: #166534; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <div class="flower">✿</div>
            <h1>KapItBangon CMS</h1>
            <p>Sign in to manage your website</p>
        </div>

        @if(session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="error-box">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-check">
                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Keep me signed in</label>
            </div>
            <button type="submit" class="btn btn-red">Sign in →</button>
        </form>
    </div>
</body>
</html>
