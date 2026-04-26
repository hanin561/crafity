<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }}'s Shop — Crafity</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fafb; color: #111827; }

        nav { padding: 0 80px; height: 72px; display: flex; justify-content: space-between; align-items: center; background: white; border-bottom: 1px solid #f3f4f6; position: sticky; top: 0; z-index: 100; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .logo { font-size: 22px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; letter-spacing: -0.5px; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a { color: #6b7280; text-decoration: none; padding: 8px 16px; font-size: 14px; font-weight: 500; border-radius: 10px; transition: all 0.15s; }
        .nav-links a:hover { color: #111827; background: #f3f4f6; }
        .nav-btn { background: linear-gradient(135deg, #f97316, #ec4899) !important; -webkit-text-fill-color: white !important; color: white !important; padding: 10px 20px !important; border-radius: 50px !important; font-weight: 700 !important; }

        .shop-banner { background: linear-gradient(135deg, #f97316 0%, #ec4899 50%, #8b5cf6 100%); height: 180px; position: relative; overflow: hidden; }
        .shop-banner::before { content: ''; position: absolute; top: -60px; right: -60px; width: 300px; height: 300px; background: rgba(255,255,255,0.10); border-radius: 50%; }
        .shop-banner::after { content: ''; position: absolute; bottom: -80px; left: 30%; width: 250px; height: 250px; background: rgba(255,255,255,0.06); border-radius: 50%; }

        .shop-header { background: white; border-bottom: 1px solid #f3f4f6; padding: 0 80px 32px; position: relative; }
        .shop-avatar-wrap { display: flex; align-items: flex-end; gap: 24px; margin-top: -44px; margin-bottom: 20px; }
        .shop-avatar { width: 88px; height: 88px; background: linear-gradient(135deg, #f97316, #ec4899); border-radius: 22px; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 900; color: white; border: 4px solid white; box-shadow: 0 4px 16px rgba(0,0,0,0.12); flex-shrink: 0; }
        .shop-info { padding-bottom: 4px; }
        .shop-name { font-size: 26px; font-weight: 900; color: #111827; letter-spacing: -0.5px; margin-bottom: 6px; }
        .shop-meta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .shop-badge { display: inline-flex; align-items: center; gap: 6px; background: #fff7ed; border: 1px solid #fed7aa; color: #f97316; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 20px; }
        .shop-products-count { font-size: 13px; color: #9ca3af; font-weight: 500; }

        .content { padding: 40px 80px; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
        .section-title { font-size: 20px; font-weight: 800; color: #111827; letter-spacing: -0.5px; }

        .products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .product-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; overflow: hidden; transition: all 0.2s; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .product-card:hover { border-color: #fed7aa; box-shadow: 0 12px 32px rgba(249,115,22,0.12); transform: translateY(-4px); }
        .product-img { width: 100%; height: 200px; background: linear-gradient(135deg, #fff7ed, #fdf2f8); display: flex; align-items: center; justify-content: center; font-size: 52px; overflow: hidden; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-body { padding: 18px; }
        .product-name { font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 6px; line-height: 1.4; }
        .product-desc { font-size: 13px; color: #9ca3af; margin-bottom: 16px; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-footer { display: flex; align-items: center; justify-content: space-between; }
        .product-price { font-size: 20px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .buy-btn { background: linear-gradient(135deg, #f97316, #ec4899); color: white; padding: 9px 18px; border-radius: 50px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; box-shadow: 0 4px 12px rgba(249,115,22,0.28); }
        .buy-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(249,115,22,0.38); }

        .empty-state { text-align: center; padding: 100px 40px; background: white; border-radius: 24px; border: 2px dashed #e5e7eb; }
        .empty-icon { font-size: 56px; margin-bottom: 20px; }
        .empty-title { font-size: 20px; font-weight: 700; color: #374151; margin-bottom: 8px; }
        .empty-sub { color: #9ca3af; font-size: 15px; }

        footer { border-top: 1px solid #e5e7eb; padding: 36px 80px; display: flex; align-items: center; justify-content: space-between; background: white; margin-top: 60px; }
        .footer-logo { font-size: 18px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        footer p { font-size: 13px; color: #9ca3af; }

        @media (max-width: 1100px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .shop-header { padding: 0 20px 24px; }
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
            <a href="/discover">Discover</a>
            <a href="/login">Login</a>
            <a href="/register" class="nav-btn">Start Selling</a>
        </div>
    </nav>

    <div class="shop-banner"></div>

    <div class="shop-header">
        <div class="shop-avatar-wrap">
            <div class="shop-avatar">{{ substr($user->name, 0, 1) }}</div>
            <div class="shop-info">
                <div class="shop-name">{{ $user->name }}</div>
                <div class="shop-meta">
                    <div class="shop-badge">✦ Crafity Seller</div>
                    <div class="shop-products-count">{{ $products->count() }} {{ $products->count() === 1 ? 'product' : 'products' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="section-header">
            <div class="section-title">Products</div>
        </div>

        @if($products->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <div class="empty-title">No products yet</div>
                <div class="empty-sub">This seller hasn't listed any products yet. Check back soon!</div>
            </div>
        @else
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-img">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                🛍️
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            @if($product->description)
                                <div class="product-desc">{{ $product->description }}</div>
                            @endif
                            <div class="product-footer">
                                <div class="product-price">${{ $product->price }}</div>
                                <a href="/products/{{ $product->id }}/buy" class="buy-btn">Buy Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <footer>
        <div class="footer-logo">Crafity</div>
        <p>© 2026 Crafity. All rights reserved.</p>
    </footer>

</body>
</html>
