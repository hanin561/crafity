<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Products — Crafity</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fafb; color: #111827; }

        nav { padding: 0 80px; height: 72px; display: flex; justify-content: space-between; align-items: center; background: white; border-bottom: 1px solid #f3f4f6; position: sticky; top: 0; z-index: 100; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .logo { font-size: 22px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; letter-spacing: -0.5px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a { color: #6b7280; text-decoration: none; padding: 8px 16px; font-size: 14px; font-weight: 500; border-radius: 10px; transition: all 0.15s; }
        .nav-links a:hover { color: #111827; background: #f3f4f6; }
        .nav-links a.active { color: #f97316; background: #fff7ed; font-weight: 600; }
        .nav-btn { background: linear-gradient(135deg, #f97316, #ec4899) !important; -webkit-text-fill-color: white !important; color: white !important; padding: 10px 20px !important; border-radius: 50px !important; font-weight: 700 !important; }
        .nav-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(249,115,22,0.35); }

        .hero { background: white; border-bottom: 1px solid #f3f4f6; padding: 64px 80px 56px; display: flex; align-items: center; gap: 60px; overflow: hidden; position: relative; }
        .hero::after { content: ''; position: absolute; right: -60px; top: -60px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(249,115,22,0.07) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
        .hero-content { flex: 1; }
        .hero-badge { display: inline-flex; align-items: center; gap: 8px; background: #fff7ed; border: 1px solid #fed7aa; color: #f97316; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 20px; margin-bottom: 20px; letter-spacing: 0.5px; }
        .hero h1 { font-size: 52px; font-weight: 900; letter-spacing: -2px; line-height: 1.08; color: #111827; margin-bottom: 16px; }
        .hero h1 span { background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero p { font-size: 17px; color: #6b7280; line-height: 1.7; max-width: 480px; }
        .hero-shapes { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; flex-shrink: 0; }
        .hero-shape { width: 120px; height: 120px; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 40px; }
        .shape-1 { background: linear-gradient(135deg, #fff7ed, #fed7aa); }
        .shape-2 { background: linear-gradient(135deg, #fdf2f8, #fbcfe8); margin-top: 20px; }
        .shape-3 { background: linear-gradient(135deg, #eff6ff, #bfdbfe); margin-top: -20px; }
        .shape-4 { background: linear-gradient(135deg, #f0fdf4, #bbf7d0); }

        .content { padding: 48px 80px; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
        .section-title { font-size: 22px; font-weight: 800; color: #111827; letter-spacing: -0.5px; }
        .section-count { font-size: 14px; color: #9ca3af; font-weight: 500; }

        .products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .product-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; overflow: hidden; transition: all 0.2s; text-decoration: none; color: inherit; display: block; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .product-card:hover { border-color: #fed7aa; box-shadow: 0 12px 32px rgba(249,115,22,0.12); transform: translateY(-4px); }
        .product-img { width: 100%; height: 210px; background: linear-gradient(135deg, #fff7ed, #fdf2f8); display: flex; align-items: center; justify-content: center; font-size: 52px; overflow: hidden; position: relative; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-seller-badge { position: absolute; bottom: 10px; left: 10px; background: white; border-radius: 20px; padding: 4px 10px; font-size: 11px; font-weight: 700; color: #374151; box-shadow: 0 2px 8px rgba(0,0,0,0.10); }
        .product-body { padding: 18px; }
        .product-name { font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 6px; line-height: 1.4; }
        .product-shop { font-size: 13px; color: #9ca3af; margin-bottom: 14px; font-weight: 500; }
        .product-footer { display: flex; align-items: center; justify-content: space-between; }
        .product-price { font-size: 20px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .buy-chip { background: #fff7ed; color: #f97316; border-radius: 20px; padding: 6px 14px; font-size: 12px; font-weight: 700; transition: all 0.15s; }
        .product-card:hover .buy-chip { background: linear-gradient(135deg, #f97316, #ec4899); color: white; }

        .empty-state { grid-column: 1 / -1; text-align: center; padding: 100px 40px; background: white; border-radius: 24px; border: 2px dashed #e5e7eb; }
        .empty-icon { font-size: 56px; margin-bottom: 20px; }
        .empty-title { font-size: 20px; font-weight: 700; color: #374151; margin-bottom: 8px; }
        .empty-sub { color: #9ca3af; font-size: 15px; }

        footer { border-top: 1px solid #e5e7eb; padding: 36px 80px; display: flex; align-items: center; justify-content: space-between; background: white; margin-top: 60px; }
        .footer-logo { font-size: 18px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        footer p { font-size: 13px; color: #9ca3af; }

        @media (max-width: 1100px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .hero { padding: 48px 24px; flex-direction: column; }
            .hero-shapes { display: none; }
            .hero h1 { font-size: 36px; }
            .content { padding: 32px 20px; }
            .products-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
            footer { padding: 28px 20px; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo">Crafity</a>
        <div class="nav-links">
            <a href="/discover" class="active">Discover</a>
            <a href="/login">Login</a>
            <a href="/register" class="nav-btn">Start Selling</a>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-content">
            <div class="hero-badge">🔥 New products added daily</div>
            <h1>Discover <span>Amazing</span><br>Products</h1>
            <p>Shop directly from real businesses — handpicked, unique, and ready to ship to you.</p>
        </div>
        <div class="hero-shapes">
            <div class="hero-shape shape-1">🛍️</div>
            <div class="hero-shape shape-2">🎁</div>
            <div class="hero-shape shape-3">✨</div>
            <div class="hero-shape shape-4">💎</div>
        </div>
    </div>

    <div class="content">
        <div class="section-header">
            <div class="section-title">🔥 Latest Products</div>
            @if(!$products->isEmpty())
                <div class="section-count">{{ $products->count() }} products available</div>
            @endif
        </div>

        <div class="products-grid">
            @if($products->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🛍️</div>
                    <div class="empty-title">No products yet</div>
                    <div class="empty-sub">Be the first to list a product on Crafity</div>
                </div>
            @else
                @foreach($products as $product)
                    <a href="/products/{{ $product->id }}/buy" class="product-card">
                        <div class="product-img">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                🛍️
                            @endif
                            <div class="product-seller-badge">{{ $product->user->name }}</div>
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-shop">by {{ $product->user->name }}</div>
                            <div class="product-footer">
                                <div class="product-price">${{ $product->price }}</div>
                                <div class="buy-chip">Buy Now</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>

    <footer>
        <div class="footer-logo">Crafity</div>
        <p>© 2026 Crafity. All rights reserved.</p>
    </footer>

</body>
</html>
