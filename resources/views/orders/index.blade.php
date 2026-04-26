<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders — Crafity</title>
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
        .page-header { margin-bottom: 32px; }
        .page-title { font-size: 26px; font-weight: 800; color: #111827; letter-spacing: -0.5px; }
        .page-sub { color: #6b7280; font-size: 14px; margin-top: 4px; }

        .table-card { background: white; border: 1.5px solid #f3f4f6; border-radius: 20px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .table-header { padding: 20px 24px; border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: space-between; }
        .table-title { font-size: 15px; font-weight: 700; color: #111827; }
        .table-count { font-size: 13px; color: #9ca3af; font-weight: 500; }

        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 13px 24px; text-align: left; font-size: 12px; font-weight: 700; color: #9ca3af; letter-spacing: 0.8px; text-transform: uppercase; background: #fafafa; border-bottom: 1px solid #f3f4f6; }
        tbody tr { border-bottom: 1px solid #f9fafb; transition: background 0.15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fafaf9; }
        td { padding: 16px 24px; font-size: 14px; color: #374151; vertical-align: middle; }

        .order-id { font-weight: 700; color: #111827; font-size: 13px; }
        .product-name-cell { font-weight: 600; color: #111827; max-width: 160px; }
        .customer-cell .name { font-weight: 600; color: #111827; }
        .customer-cell .email { font-size: 12px; color: #9ca3af; margin-top: 2px; }
        .price-cell { font-weight: 800; background: linear-gradient(135deg, #f97316, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 15px; }
        .date-cell { color: #9ca3af; font-size: 13px; }
        .phone-cell { color: #6b7280; font-size: 13px; }
        .address-cell { color: #6b7280; font-size: 13px; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fff7ed; color: #f97316; }
        .status-confirmed { background: #f0fdf4; color: #16a34a; }
        .status-delivered { background: #eff6ff; color: #2563eb; }
        .status-cancelled { background: #fff1f2; color: #e11d48; }

        .empty-state { text-align: center; padding: 80px 40px; }
        .empty-icon { font-size: 56px; margin-bottom: 20px; }
        .empty-title { font-size: 20px; font-weight: 700; color: #374151; margin-bottom: 8px; }
        .empty-sub { color: #9ca3af; font-size: 15px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">Crafity</div>

        <div class="nav-section">Main</div>
        <a href="/dashboard" class="nav-item">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="/products" class="nav-item">
            <span class="nav-icon">📦</span> Products
        </a>
        <a href="/orders" class="nav-item active">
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
            <div class="page-title">Orders</div>
            <div class="page-sub">{{ $orders->count() }} {{ $orders->count() === 1 ? 'order' : 'orders' }} from your customers</div>
        </div>

        <div class="table-card">
            @if($orders->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🛒</div>
                    <div class="empty-title">No orders yet</div>
                    <div class="empty-sub">When customers buy from your shop, their orders will appear here</div>
                </div>
            @else
                <div class="table-header">
                    <div class="table-title">All Orders</div>
                    <div class="table-count">{{ $orders->count() }} total</div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Product</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $o)
                            <tr>
                                <td><span class="order-id">#{{ $o->id }}</span></td>
                                <td><div class="product-name-cell">{{ $o->product->name }}</div></td>
                                <td>
                                    <div class="customer-cell">
                                        <div class="name">{{ $o->buyer_name }}</div>
                                        <div class="email">{{ $o->buyer_email }}</div>
                                    </div>
                                </td>
                                <td><span class="phone-cell">{{ $o->buyer_phone ?: '—' }}</span></td>
                                <td><span class="address-cell">{{ $o->buyer_address ?: '—' }}</span></td>
                                <td><span class="price-cell">${{ $o->price }}</span></td>
                                <td>
                                    @php
                                        $statusClass = match(strtolower($o->status)) {
                                            'confirmed' => 'status-confirmed',
                                            'delivered' => 'status-delivered',
                                            'cancelled' => 'status-cancelled',
                                            default => 'status-pending',
                                        };
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ ucfirst($o->status) }}</span>
                                </td>
                                <td><span class="date-cell">{{ $o->created_at->format('M d, Y') }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</body>
</html>
