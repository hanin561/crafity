<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Crafity</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fafb; color: #111827; min-height: 100vh; }

        nav { padding: 0 80px; height: 68px; display: flex; justify-content: space-between; align-items: center; background: white; border-bottom: 1px solid #f3f4f6; box-shadow: 0 1px 4px rgba(0,0,0,0.04); position: sticky; top: 0; z-index: 50; }
        .logo { font-size: 22px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; }
        .nav-back { font-size: 14px; color: #6b7280; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 6px; transition: color 0.2s; }
        .nav-back:hover { color: #f97316; }

        .checkout-wrap { max-width: 960px; margin: 60px auto; padding: 0 24px; display: grid; grid-template-columns: 1fr 400px; gap: 32px; align-items: start; }

        .product-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 24px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .product-img { width: 100%; height: 240px; background: linear-gradient(135deg, #fff7ed, #fdf2f8); display: flex; align-items: center; justify-content: center; font-size: 72px; overflow: hidden; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-details { padding: 28px; }
        .product-tag { display: inline-flex; align-items: center; gap: 6px; background: #fff7ed; color: #f97316; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 20px; margin-bottom: 14px; }
        .product-name { font-size: 22px; font-weight: 800; color: #111827; margin-bottom: 8px; letter-spacing: -0.5px; }
        .product-desc { font-size: 14px; color: #6b7280; line-height: 1.7; margin-bottom: 20px; }
        .product-price-row { display: flex; align-items: center; justify-content: space-between; padding-top: 20px; border-top: 1px solid #f3f4f6; }
        .product-price { font-size: 32px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stock-indicator { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #16a34a; font-weight: 600; }
        .stock-dot { width: 8px; height: 8px; background: #16a34a; border-radius: 50%; }

        .trust-badges { display: flex; gap: 16px; margin-top: 20px; }
        .trust-badge { flex: 1; display: flex; align-items: center; gap: 8px; background: #f9fafb; border-radius: 12px; padding: 12px; }
        .trust-badge-icon { font-size: 18px; }
        .trust-badge-text { font-size: 12px; color: #6b7280; font-weight: 500; line-height: 1.4; }

        .form-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 24px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .form-title { font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 6px; }
        .form-sub { font-size: 14px; color: #9ca3af; margin-bottom: 28px; }
        .form-divider { height: 1px; background: #f3f4f6; margin: 20px 0; }

        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        input, textarea { width: 100%; background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 12px; padding: 13px 16px; color: #111827; font-size: 15px; font-family: 'Inter', sans-serif; outline: none; transition: all 0.2s; }
        input:focus, textarea:focus { border-color: #f97316; background: white; box-shadow: 0 0 0 4px rgba(249,115,22,0.08); }
        input::placeholder, textarea::placeholder { color: #9ca3af; }
        textarea { height: 90px; resize: none; }

        .order-summary { background: #f9fafb; border-radius: 14px; padding: 18px; margin-bottom: 20px; }
        .summary-row { display: flex; justify-content: space-between; align-items: center; font-size: 14px; color: #6b7280; margin-bottom: 10px; }
        .summary-row:last-child { margin-bottom: 0; font-weight: 700; color: #111827; font-size: 16px; border-top: 1px solid #e5e7eb; padding-top: 10px; margin-top: 6px; }
        .summary-total-price { font-size: 18px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .btn-submit { width: 100%; background: linear-gradient(135deg, #f97316, #ec4899); color: white; padding: 16px; border-radius: 14px; border: none; font-size: 16px; font-weight: 700; cursor: pointer; font-family: 'Inter', sans-serif; transition: all 0.2s; box-shadow: 0 6px 20px rgba(249,115,22,0.35); display: flex; align-items: center; justify-content: center; gap: 10px; }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 10px 28px rgba(249,115,22,0.45); }
        .secure-text { text-align: center; font-size: 12px; color: #9ca3af; margin-top: 14px; display: flex; align-items: center; justify-content: center; gap: 6px; }

        @media (max-width: 768px) {
            nav { padding: 0 20px; }
            .checkout-wrap { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo">Crafity</a>
        <a href="javascript:history.back()" class="nav-back">← Back to shop</a>
    </nav>

    <div class="checkout-wrap">

        <div class="product-card">
            <div class="product-img">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    🛍️
                @endif
            </div>
            <div class="product-details">
                <div class="product-tag">🛍️ Crafity Product</div>
                <div class="product-name">{{ $product->name }}</div>
                @if($product->description)
                    <div class="product-desc">{{ $product->description }}</div>
                @endif
                <div class="product-price-row">
                    <div class="product-price">${{ $product->price }}</div>
                    <div class="stock-indicator">
                        <div class="stock-dot"></div>
                        In stock
                    </div>
                </div>
            </div>
            <div style="padding: 0 28px 28px;">
                <div class="trust-badges">
                    <div class="trust-badge">
                        <div class="trust-badge-icon">🔒</div>
                        <div class="trust-badge-text">Secure checkout</div>
                    </div>
                    <div class="trust-badge">
                        <div class="trust-badge-icon">✓</div>
                        <div class="trust-badge-text">Verified seller</div>
                    </div>
                    <div class="trust-badge">
                        <div class="trust-badge-icon">🚚</div>
                        <div class="trust-badge-text">Fast delivery</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-card">
            <div class="form-title">Complete Order</div>
            <div class="form-sub">Enter your details to place the order</div>

            <form method="POST" action="/products/{{ $product->id }}/buy">
                @csrf

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="buyer_name" value="{{ auth()->user()->name }}" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="buyer_email" value="{{ auth()->user()->email }}" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="buyer_phone" placeholder="+961 xx xxx xxx">
                </div>
                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="buyer_address" placeholder="Street, City, Country..."></textarea>
                </div>

                <div class="form-divider"></div>

                <div class="order-summary">
                    <div class="summary-row">
                        <span>{{ $product->name }}</span>
                        <span>${{ $product->price }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Arranged by seller</span>
                    </div>
                    <div class="summary-row">
                        <span>Total</span>
                        <span class="summary-total-price">${{ $product->price }}</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    🛒 Place Order · ${{ $product->price }}
                </button>
                <div class="secure-text">🔒 Your information is protected</div>
            </form>
        </div>

    </div>

</body>
</html>
