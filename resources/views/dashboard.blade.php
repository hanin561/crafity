<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Crafity</title>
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
        .user-name { font-size: 14px; font-weight: 700; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-email { font-size: 12px; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; }
        .logout-btn { width: 100%; background: white; border: 1.5px solid #e5e7eb; color: #6b7280; padding: 10px; border-radius: 12px; cursor: pointer; font-size: 14px; font-weight: 600; font-family: 'Inter', sans-serif; transition: all 0.2s; }
        .logout-btn:hover { border-color: #f97316; color: #f97316; }

        .main { margin-left: 256px; padding: 40px 48px; min-height: 100vh; flex: 1; }
        .page-header { margin-bottom: 36px; }
        .page-title { font-size: 26px; font-weight: 800; color: #111827; letter-spacing: -0.5px; }
        .page-sub { color: #6b7280; font-size: 15px; margin-top: 6px; }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; border-radius: 20px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); border: 1px solid #f3f4f6; position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; border-radius: 50%; opacity: 0.08; }
        .stat-card.orange::before { background: #f97316; }
        .stat-card.blue::before { background: #3b82f6; }
        .stat-card.purple::before { background: #8b5cf6; }
        .stat-card.green::before { background: #10b981; }
        .stat-icon { font-size: 24px; margin-bottom: 16px; }
        .stat-label { font-size: 13px; font-weight: 600; color: #9ca3af; margin-bottom: 8px; letter-spacing: 0.3px; text-transform: uppercase; font-size: 11px; }
        .stat-value { font-size: 30px; font-weight: 900; color: #111827; letter-spacing: -1px; }
        .stat-value.orange { background: linear-gradient(135deg, #f97316, #fb923c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-value.blue { background: linear-gradient(135deg, #3b82f6, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-value.purple { background: linear-gradient(135deg, #8b5cf6, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-value.green { background: linear-gradient(135deg, #10b981, #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-change { font-size: 12px; color: #9ca3af; margin-top: 8px; font-weight: 500; }

        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .section-title { font-size: 18px; font-weight: 700; color: #111827; }
        .see-all { font-size: 14px; color: #f97316; text-decoration: none; font-weight: 600; }
        .see-all:hover { text-decoration: underline; }

        .actions-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .action-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; padding: 28px; cursor: pointer; transition: all 0.2s; text-decoration: none; color: #111827; display: block; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .action-card:hover { border-color: #fed7aa; box-shadow: 0 8px 24px rgba(249,115,22,0.10); transform: translateY(-2px); }
        .action-icon { font-size: 32px; margin-bottom: 16px; }
        .action-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 6px; color: #111827; }
        .action-card p { color: #9ca3af; font-size: 13px; line-height: 1.5; }
        .action-card .action-arrow { font-size: 20px; color: #f97316; margin-top: 16px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">Crafity</div>

        <div class="nav-section">Main</div>
        <a href="/dashboard" class="nav-item active">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="/products" class="nav-item">
            <span class="nav-icon">📦</span> Products
        </a>
        <a href="/orders" class="nav-item">
            <span class="nav-icon">🛒</span> Orders
            @if($ordersCount > 0)
                <span class="nav-badge">{{ $ordersCount }}</span>
            @endif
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
            <div class="page-title">Welcome back, {{ auth()->user()->name }} 👋</div>
            <div class="page-sub">Here's what's happening with your store today.</div>
        </div>

        <div class="stats-grid">
            <div class="stat-card orange">
                <div class="stat-icon">💸</div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value orange">${{ $totalRevenue }}</div>
                <div class="stat-change">All-time earnings</div>
            </div>
            <div class="stat-card blue">
                <div class="stat-icon">🛒</div>
                <div class="stat-label">Orders</div>
                <div class="stat-value blue">{{ $ordersCount }}</div>
                <div class="stat-change">Total orders received</div>
            </div>
            <div class="stat-card purple">
                <div class="stat-icon">📦</div>
                <div class="stat-label">Products</div>
                <div class="stat-value purple">{{ $productsCount }}</div>
                <div class="stat-change">Active listings</div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">👥</div>
                <div class="stat-label">Visitors</div>
                <div class="stat-value green">—</div>
                <div class="stat-change">Coming soon</div>
            </div>
        </div>

        <div class="section-header">
            <div class="section-title">Quick Actions</div>
        </div>
        <div class="actions-grid">
            <a href="/products/create" class="action-card">
                <div class="action-icon">➕</div>
                <h3>Add Product</h3>
                <p>List a new product in your shop and start selling</p>
                <div class="action-arrow">→</div>
            </a>
            <a href="/orders" class="action-card">
                <div class="action-icon">🛒</div>
                <h3>View Orders</h3>
                <p>{{ $ordersCount }} {{ $ordersCount === 1 ? 'order' : 'orders' }} waiting for you</p>
                <div class="action-arrow">→</div>
            </a>
            <a href="#" class="action-card">
                <div class="action-icon">🎁</div>
                <h3>Create Giveaway</h3>
                <p>Run a giveaway to grow your audience and reward customers</p>
                <div class="action-arrow">→</div>
            </a>
        </div>
    </div>

</body>
</html>
