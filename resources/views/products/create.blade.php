<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — Crafity</title>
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

        .sidebar-footer { margin-top: auto; }
        .user-card { display: flex; align-items: center; gap: 12px; padding: 12px; background: #f9fafb; border-radius: 14px; margin-bottom: 12px; }
        .user-avatar { width: 38px; height: 38px; background: linear-gradient(135deg, #f97316, #ec4899); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px; color: white; flex-shrink: 0; }
        .user-name { font-size: 14px; font-weight: 700; color: #111827; }
        .user-email { font-size: 12px; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; }
        .logout-btn { width: 100%; background: white; border: 1.5px solid #e5e7eb; color: #6b7280; padding: 10px; border-radius: 12px; cursor: pointer; font-size: 14px; font-weight: 600; font-family: 'Inter', sans-serif; transition: all 0.2s; }
        .logout-btn:hover { border-color: #f97316; color: #f97316; }

        .main { margin-left: 256px; padding: 40px 48px; min-height: 100vh; flex: 1; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #6b7280; text-decoration: none; font-size: 14px; font-weight: 500; margin-bottom: 28px; transition: color 0.2s; }
        .back-link:hover { color: #f97316; }
        .page-title { font-size: 26px; font-weight: 800; color: #111827; letter-spacing: -0.5px; margin-bottom: 8px; }
        .page-sub { color: #6b7280; font-size: 14px; margin-bottom: 36px; }

        .form-layout { display: grid; grid-template-columns: 1fr 360px; gap: 24px; align-items: start; }
        .form-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; padding: 32px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .card-title { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #f3f4f6; }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .label-hint { font-size: 12px; color: #9ca3af; font-weight: 400; margin-left: 6px; }
        input[type="text"], input[type="number"], textarea { width: 100%; background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 12px; padding: 13px 16px; color: #111827; font-size: 15px; font-family: 'Inter', sans-serif; outline: none; transition: all 0.2s; }
        input[type="text"]:focus, input[type="number"]:focus, textarea:focus { border-color: #f97316; background: white; box-shadow: 0 0 0 4px rgba(249,115,22,0.08); }
        input::placeholder, textarea::placeholder { color: #9ca3af; }
        textarea { height: 120px; resize: vertical; }

        .price-input-wrap { position: relative; }
        .price-prefix { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #6b7280; font-weight: 600; font-size: 15px; }
        .price-input-wrap input { padding-left: 32px; }

        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .upload-area { border: 2px dashed #e5e7eb; border-radius: 16px; padding: 36px; text-align: center; cursor: pointer; transition: all 0.2s; background: #f9fafb; }
        .upload-area:hover { border-color: #f97316; background: #fff7ed; }
        .upload-icon { font-size: 36px; margin-bottom: 12px; }
        .upload-text { font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 4px; }
        .upload-sub { font-size: 13px; color: #9ca3af; }
        input[type="file"] { display: none; }

        .btn-submit { width: 100%; background: linear-gradient(135deg, #f97316, #ec4899); color: white; padding: 15px; border-radius: 14px; border: none; font-size: 16px; font-weight: 700; cursor: pointer; font-family: 'Inter', sans-serif; transition: all 0.2s; box-shadow: 0 4px 16px rgba(249,115,22,0.30); }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(249,115,22,0.40); }

        .preview-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .preview-img { width: 100%; height: 220px; background: linear-gradient(135deg, #fff7ed, #fdf2f8); display: flex; align-items: center; justify-content: center; font-size: 56px; }
        .preview-body { padding: 20px; }
        .preview-name { font-size: 17px; font-weight: 700; color: #111827; margin-bottom: 6px; }
        .preview-price { font-size: 24px; font-weight: 900; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .preview-label { font-size: 12px; font-weight: 600; color: #9ca3af; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 16px; }
        .tip-box { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 14px; padding: 16px; margin-top: 20px; }
        .tip-box p { font-size: 13px; color: #92400e; line-height: 1.6; }
        .tip-box strong { color: #f97316; }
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
        <a href="/products" class="back-link">← Back to Products</a>
        <div class="page-title">Add New Product</div>
        <div class="page-sub">Fill in the details below to list your product on Crafity</div>

        <form method="POST" action="/products" enctype="multipart/form-data">
            @csrf
            <div class="form-layout">
                <div>
                    <div class="form-card" style="margin-bottom:20px">
                        <div class="card-title">Product Details</div>
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="name" placeholder="e.g. Handmade Leather Bag" required>
                        </div>
                        <div class="form-group">
                            <label>Description <span class="label-hint">optional</span></label>
                            <textarea name="description" placeholder="Describe your product — materials, dimensions, what makes it special..."></textarea>
                        </div>
                        <div class="two-col">
                            <div class="form-group">
                                <label>Price (USD)</label>
                                <div class="price-input-wrap">
                                    <span class="price-prefix">$</span>
                                    <input type="number" name="price" step="0.01" min="0" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Stock Quantity</label>
                                <input type="number" name="stock" min="0" placeholder="e.g. 10" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        <div class="card-title">Product Image</div>
                        <label for="image-input">
                            <div class="upload-area">
                                <div class="upload-icon">🖼️</div>
                                <div class="upload-text">Click to upload an image</div>
                                <div class="upload-sub">PNG, JPG or WEBP · Max 5MB</div>
                            </div>
                        </label>
                        <input type="file" name="image" id="image-input" accept="image/*">
                    </div>
                </div>

                <div>
                    <div class="preview-card" style="margin-bottom:20px">
                        <div class="preview-img">🛍️</div>
                        <div class="preview-body">
                            <div class="preview-label">Preview</div>
                            <div class="preview-name">Your product name</div>
                            <div class="preview-price">$0.00</div>
                        </div>
                    </div>

                    <div class="tip-box">
                        <p><strong>💡 Tip:</strong> Products with clear photos and detailed descriptions sell up to 3× more on Crafity.</p>
                    </div>

                    <button type="submit" class="btn-submit" style="margin-top:20px">Publish Product →</button>
                </div>
            </div>
        </form>
    </div>

</body>
</html>
