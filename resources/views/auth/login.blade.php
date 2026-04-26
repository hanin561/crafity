<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Crafity</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; }

        .brand-panel { flex: 1; background: linear-gradient(145deg, #f97316 0%, #ec4899 60%, #8b5cf6 100%); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 60px; position: relative; overflow: hidden; }
        .brand-panel::before { content: ''; position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: rgba(255,255,255,0.08); border-radius: 50%; }
        .brand-panel::after { content: ''; position: absolute; bottom: -80px; left: -80px; width: 300px; height: 300px; background: rgba(255,255,255,0.06); border-radius: 50%; }
        .brand-logo { font-size: 32px; font-weight: 900; color: white; letter-spacing: -1px; margin-bottom: 48px; position: relative; z-index: 1; }
        .brand-headline { font-size: 40px; font-weight: 800; color: white; line-height: 1.2; letter-spacing: -1.5px; margin-bottom: 20px; position: relative; z-index: 1; }
        .brand-sub { color: rgba(255,255,255,0.75); font-size: 16px; line-height: 1.7; max-width: 340px; position: relative; z-index: 1; }
        .brand-features { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; position: relative; z-index: 1; }
        .brand-feature { display: flex; align-items: center; gap: 14px; color: white; font-size: 15px; font-weight: 500; }
        .brand-feature-icon { width: 36px; height: 36px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }

        .form-panel { width: 480px; background: white; display: flex; align-items: center; justify-content: center; padding: 60px 48px; }
        .form-inner { width: 100%; max-width: 380px; }
        .form-title { font-size: 28px; font-weight: 800; color: #111827; margin-bottom: 8px; letter-spacing: -0.5px; }
        .form-sub { color: #6b7280; font-size: 15px; margin-bottom: 36px; }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        input { width: 100%; background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 12px; padding: 13px 16px; color: #111827; font-size: 15px; font-family: 'Inter', sans-serif; outline: none; transition: all 0.2s; }
        input:focus { border-color: #f97316; background: white; box-shadow: 0 0 0 4px rgba(249,115,22,0.08); }
        input::placeholder { color: #9ca3af; }

        .btn { width: 100%; background: linear-gradient(135deg, #f97316, #ec4899); color: white; padding: 15px; border-radius: 12px; border: none; font-size: 16px; font-weight: 700; cursor: pointer; font-family: 'Inter', sans-serif; transition: all 0.2s; box-shadow: 0 4px 16px rgba(249,115,22,0.30); margin-top: 8px; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(249,115,22,0.40); }
        .btn:active { transform: translateY(0); }

        .form-link { text-align: center; margin-top: 28px; color: #6b7280; font-size: 14px; }
        .form-link a { color: #f97316; text-decoration: none; font-weight: 600; }
        .form-link a:hover { text-decoration: underline; }

        .error-box { background: #fff1f2; border: 1.5px solid #fecdd3; border-radius: 12px; padding: 14px 16px; margin-bottom: 24px; }
        .error-box p { font-size: 14px; color: #e11d48; font-weight: 500; line-height: 1.6; }

        @media (max-width: 900px) {
            .brand-panel { display: none; }
            .form-panel { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="brand-panel">
        <div class="brand-logo">Crafity</div>
        <div class="brand-headline">Welcome back,<br>seller.</div>
        <div class="brand-sub">Log in to manage your store, track your orders, and grow your business.</div>
        <div class="brand-features">
            <div class="brand-feature">
                <div class="brand-feature-icon">📊</div>
                <span>Real-time sales dashboard</span>
            </div>
            <div class="brand-feature">
                <div class="brand-feature-icon">🛒</div>
                <span>Order management made easy</span>
            </div>
            <div class="brand-feature">
                <div class="brand-feature-icon">🎁</div>
                <span>Giveaways & loyalty rewards</span>
            </div>
        </div>
    </div>

    <div class="form-panel">
        <div class="form-inner">
            <div class="form-title">Sign in</div>
            <div class="form-sub">Enter your credentials to continue</div>

            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Your password" required>
                </div>
                <button type="submit" class="btn">Sign in →</button>
            </form>

            <div class="form-link">
                Don't have an account? <a href="/register">Create one for free</a>
            </div>
        </div>
    </div>

</body>
</html>
