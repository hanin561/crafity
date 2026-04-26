<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Crafity</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; }

        .brand-panel { flex: 1; background: linear-gradient(145deg, #8b5cf6 0%, #ec4899 50%, #f97316 100%); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 60px; position: relative; overflow: hidden; }
        .brand-panel::before { content: ''; position: absolute; top: -80px; right: -80px; width: 380px; height: 380px; background: rgba(255,255,255,0.08); border-radius: 50%; }
        .brand-panel::after { content: ''; position: absolute; bottom: -100px; left: -60px; width: 320px; height: 320px; background: rgba(255,255,255,0.06); border-radius: 50%; }
        .brand-logo { font-size: 32px; font-weight: 900; color: white; letter-spacing: -1px; margin-bottom: 48px; position: relative; z-index: 1; }
        .brand-headline { font-size: 40px; font-weight: 800; color: white; line-height: 1.2; letter-spacing: -1.5px; margin-bottom: 20px; position: relative; z-index: 1; }
        .brand-sub { color: rgba(255,255,255,0.75); font-size: 16px; line-height: 1.7; max-width: 340px; position: relative; z-index: 1; }
        .brand-stats { margin-top: 52px; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; position: relative; z-index: 1; width: 100%; max-width: 340px; }
        .stat-pill { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); border-radius: 16px; padding: 20px; }
        .stat-pill .num { font-size: 28px; font-weight: 800; color: white; margin-bottom: 4px; }
        .stat-pill .lbl { font-size: 13px; color: rgba(255,255,255,0.75); font-weight: 500; }

        .form-panel { width: 500px; background: white; display: flex; align-items: center; justify-content: center; padding: 60px 48px; overflow-y: auto; }
        .form-inner { width: 100%; max-width: 380px; }
        .form-title { font-size: 28px; font-weight: 800; color: #111827; margin-bottom: 8px; letter-spacing: -0.5px; }
        .form-sub { color: #6b7280; font-size: 15px; margin-bottom: 36px; }

        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        input { width: 100%; background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 12px; padding: 13px 16px; color: #111827; font-size: 15px; font-family: 'Inter', sans-serif; outline: none; transition: all 0.2s; }
        input:focus { border-color: #8b5cf6; background: white; box-shadow: 0 0 0 4px rgba(139,92,246,0.08); }
        input::placeholder { color: #9ca3af; }

        .btn { width: 100%; background: linear-gradient(135deg, #8b5cf6, #ec4899); color: white; padding: 15px; border-radius: 12px; border: none; font-size: 16px; font-weight: 700; cursor: pointer; font-family: 'Inter', sans-serif; transition: all 0.2s; box-shadow: 0 4px 16px rgba(139,92,246,0.30); margin-top: 8px; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(139,92,246,0.40); }
        .btn:active { transform: translateY(0); }

        .form-link { text-align: center; margin-top: 28px; color: #6b7280; font-size: 14px; }
        .form-link a { color: #8b5cf6; text-decoration: none; font-weight: 600; }
        .form-link a:hover { text-decoration: underline; }

        .error-box { background: #fff1f2; border: 1.5px solid #fecdd3; border-radius: 12px; padding: 14px 16px; margin-bottom: 24px; }
        .error-box p { font-size: 14px; color: #e11d48; font-weight: 500; line-height: 1.6; }

        .terms { font-size: 13px; color: #9ca3af; text-align: center; margin-top: 20px; line-height: 1.5; }
        .terms a { color: #6b7280; }

        @media (max-width: 900px) {
            .brand-panel { display: none; }
            .form-panel { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="brand-panel">
        <div class="brand-logo">Crafity</div>
        <div class="brand-headline">Start selling<br>today. Free.</div>
        <div class="brand-sub">Join thousands of businesses growing with Crafity's all-in-one selling platform.</div>
        <div class="brand-stats">
            <div class="stat-pill">
                <div class="num">10k+</div>
                <div class="lbl">Active sellers</div>
            </div>
            <div class="stat-pill">
                <div class="num">$2M+</div>
                <div class="lbl">Revenue generated</div>
            </div>
            <div class="stat-pill">
                <div class="num">Free</div>
                <div class="lbl">Always to start</div>
            </div>
            <div class="stat-pill">
                <div class="num">5★</div>
                <div class="lbl">Seller rating</div>
            </div>
        </div>
    </div>

    <div class="form-panel">
        <div class="form-inner">
            <div class="form-title">Create account</div>
            <div class="form-sub">Start selling smarter today</div>

            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Your full name" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 8 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Repeat your password" required>
                </div>
                <button type="submit" class="btn">Create Account →</button>
            </form>

            <div class="form-link">
                Already have an account? <a href="/login">Sign in</a>
            </div>
            <div class="terms">By signing up you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</div>
        </div>
    </div>

</body>
</html>
