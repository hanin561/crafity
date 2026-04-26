<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — Crafity</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f9fafb; color: #111827; display: flex; }

        .sidebar { position: fixed; left: 0; top: 0; width: 256px; height: 100vh; background: white; border-right: 1px solid #f3f4f6; padding: 28px 20px; display: flex; flex-direction: column; box-shadow: 1px 0 4px rgba(0,0,0,0.04); z-index: 50; }
        .logo { font-size: 22px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 36px; padding: 0 8px; }
        .nav-section { font-size: 11px; font-weight: 700; color: #9ca3af; letter-spacing: 1.5px; text-transform: uppercase; padding: 0 12px; margin-bottom: 8px; margin-top: 8px; }
        .nav-item { display: flex; align-items: center; gap: 11px; padding: 11px 14px; border-radius: 12px; color: #6b7280; text-decoration: none; font-size: 14px; font-weight: 500; margin-bottom: 2px; transition: all 0.15s; }
        .nav-item:hover { background: #f9fafb; color: #111827; }
        .nav-item.active { background: #fff7ed; color: #f97316; font-weight: 600; }
        .nav-icon { font-size: 17px; width: 20px; text-align: center; }
        .nav-badge { margin-left: auto; background: linear-gradient(135deg, #f97316, #ec4899); color: white; border-radius: 20px; padding: 2px 9px; font-size: 11px; font-weight: 700; }

        .sidebar-footer { margin-top: auto; }
        .user-card { display: flex; align-items: center; gap: 12px; padding: 12px; background: #f9fafb; border-radius: 14px; margin-bottom: 12px; }
        .user-avatar { width: 38px; height: 38px; background: linear-gradient(135deg, #f97316, #ec4899); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px; color: white; flex-shrink: 0; }
        .user-name { font-size: 14px; font-weight: 700; color: #111827; }
        .user-email { font-size: 12px; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; }
        .logout-btn { width: 100%; background: white; border: 1.5px solid #e5e7eb; color: #6b7280; padding: 10px; border-radius: 12px; cursor: pointer; font-size: 14px; font-weight: 600; font-family: 'Inter', sans-serif; transition: all 0.2s; }
        .logout-btn:hover { border-color: #f97316; color: #f97316; }

        .main { margin-left: 256px; padding: 40px 48px; min-height: 100vh; flex: 1; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 36px; }
        .page-title { font-size: 26px; font-weight: 800; color: #111827; letter-spacing: -0.5px; }
        .page-sub { color: #6b7280; font-size: 14px; margin-top: 4px; }

        .btn-add { display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #f97316, #ec4899); color: white; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-size: 14px; font-weight: 700; box-shadow: 0 4px 14px rgba(249,115,22,0.30); transition: all 0.2s; }
        .btn-add:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(249,115,22,0.40); }

        .products-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .product-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.05); transition: all 0.2s; }
        .product-card:hover { border-color: #fed7aa; box-shadow: 0 8px 24px rgba(249,115,22,0.10); }
        .product-img { width: 100%; height: 180px; background: linear-gradient(135deg, #fff7ed, #fdf2f8); display: flex; align-items: center; justify-content: center; font-size: 48px; overflow: hidden; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-body { padding: 20px; }
        .product-name { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 8px; }
        .product-meta { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .product-price { font-size: 22px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stock-badge { display: inline-flex; align-items: center; gap: 6px; background: #f0fdf4; color: #16a34a; border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; }
        .stock-badge.low { background: #fff7ed; color: #f97316; }
        .product-actions { display: grid; grid-template-columns: 1fr; gap: 8px; }
        .btn-delete { width: 100%; background: white; border: 1.5px solid #fee2e2; color: #ef4444; padding: 10px; border-radius: 10px; cursor: pointer; font-size: 14px; font-weight: 600; font-family: 'Inter', sans-serif; transition: all 0.2s; }
        .btn-delete:hover { background: #fff1f2; border-color: #ef4444; }

        .empty-state { text-align: center; padding: 100px 40px; background: white; border-radius: 24px; border: 1.5px dashed #e5e7eb; }
        .empty-icon { font-size: 56px; margin-bottom: 20px; }
        .empty-title { font-size: 20px; font-weight: 700; color: #374151; margin-bottom: 8px; }
        .empty-sub { color: #9ca3af; font-size: 15px; margin-bottom: 28px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">Crafity</div>

        <div class="nav-section">Main</div>
        <a href="/dashboard" class="nav-item">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="/products" class="nav-item active">
            <span class="nav-icon">📦</span> Products
        </a>
        <a href="/orders" class="nav-item">
            <span class="nav-icon">🛒</span> Orders
        </a>

        <div class="nav-section" style="margin-top:16px;">Growth</div>
        <a href="#" class="nav-item">
            <span class="nav-icon">🎁</span> Giveaways
        </a>
        <a href="#" class="nav-item">
            <span class="nav-icon">💰</span> Revenue
        </a>
        <a href="#" class="nav-item">
            <span class="nav-icon">⚙️</span> Settings
        </a>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div style="min-width:0">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-email">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="logout-btn">← Log out</button>
            </form>
        </div>
    </div>

    <div class="main">
        <div class="page-header">
            <div>
                <div class="page-title">My Products</div>
                <div class="page-sub">{{ $products->count() }} {{ $products->count() === 1 ? 'product' : 'products' }} in your shop</div>
            </div>
            <a href="/products/create" class="btn-add">+ Add Product</a>
        </div>

        @if($products->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <div class="empty-title">No products yet</div>
                <div class="empty-sub">Add your first product and start selling on Crafity</div>
                <a href="/products/create" class="btn-add" style="display:inline-flex;">+ Add your first product</a>
            </div>
        @else
            <div class="products-grid">
                @foreach($products as $p)
                    <div class="product-card">
                        <div class="product-img">
                            @if($p->image)
                                <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}">
                            @else
                                🛍️
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $p->name }}</div>
                            <div class="product-meta">
                                <div class="product-price">${{ $p->price }}</div>
                                <span class="stock-badge {{ $p->stock <= 5 ? 'low' : '' }}">
                                    {{ $p->stock > 0 ? $p->stock . ' in stock' : 'Out of stock' }}
                                </span>
                            </div>
                            <div class="product-actions">
                                <form method="POST" action="/products/{{ $p->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Delete this product?')">Delete product</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</body>
</html>
