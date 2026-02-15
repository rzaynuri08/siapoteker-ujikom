<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - MediCare+</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            line-height: 1.6;
            background: #f9fafb;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
            color: #333;
            text-decoration: none;
        }

        .logo i {
            background: #10B981;
            color: white;
            padding: 8px;
            border-radius: 8px;
            margin-right: 8px;
            font-size: 18px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #10B981;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
            font-size: 14px;
        }

        /* Breadcrumb */
        .breadcrumb {
            padding: 20px 0;
            background: white;
            margin-bottom: 30px;
        }

        .breadcrumb-list {
            display: flex;
            gap: 10px;
            list-style: none;
            font-size: 14px;
        }

        .breadcrumb-list li {
            color: #6b7280;
        }

        .breadcrumb-list a {
            color: #10B981;
            text-decoration: none;
            font-weight: 500;
        }

        /* Page Header */
        .page-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        /* Orders Container */
        .orders-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        /* Order Card */
        .order-card {
            border-bottom: 1px solid #e5e7eb;
            padding: 20px 30px;
            transition: background 0.3s;
        }

        .order-card:last-child {
            border-bottom: none;
        }

        .order-card:hover {
            background: #f9fafb;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .order-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .order-id {
            font-weight: 600;
            color: #1f2937;
            font-size: 15px;
        }

        .order-id i {
            color: #10B981;
            margin-right: 5px;
        }

        .order-date {
            color: #6b7280;
            font-size: 13px;
        }

        .order-date i {
            margin-right: 5px;
        }

        .order-status {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-dalam pengantaran {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-success {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .order-items {
            margin-bottom: 15px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
        }

        .item-image {
            width: 60px;
            height: 60px;
            background: #f9fafb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .item-image i {
            font-size: 28px;
            color: #e5e7eb;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .item-qty {
            color: #6b7280;
            font-size: 13px;
        }

        .item-price {
            font-weight: 600;
            color: #10B981;
            font-size: 14px;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }

        .order-total {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .total-label {
            color: #6b7280;
            font-size: 14px;
        }

        .total-amount {
            font-size: 18px;
            font-weight: 700;
            color: #10B981;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        .btn-detail {
            background: #10B981;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-detail:hover {
            background: #059669;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 30px;
        }

        .empty-state i {
            font-size: 64px;
            color: #e5e7eb;
            margin-bottom: 20px;
            display: block;
        }

        .empty-state h3 {
            font-size: 20px;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #6b7280;
            margin-bottom: 20px;
        }

        .btn-shop {
            background: #10B981;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn-shop:hover {
            background: #059669;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 30px 0;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: #10B981;
            color: white;
            border-color: #10B981;
        }

        .pagination .active {
            background: #10B981;
            color: white;
            border-color: #10B981;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .order-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .order-footer {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .order-actions {
                width: 100%;
            }

            .btn-detail {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <a href="/" class="logo">
                <i class="fas fa-plus-square"></i>
                <span>MediCare+</span>
            </a>
            <ul class="nav-links">
                <li><a href="/">Beranda</a></li>
                <li><a href="/products">Produk</a></li>
            </ul>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </nav>
    </header>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <ul class="breadcrumb-list">
                <li><a href="/">Beranda</a></li>
                <li><i class="fas fa-chevron-right"></i></li>
                <li>Riwayat Transaksi</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-receipt"></i> Riwayat Transaksi
            </h1>
            <p class="page-subtitle">Lihat semua pesanan dan transaksi Anda</p>
        </div>

        <!-- Orders List -->
        <div class="orders-container">
            @forelse($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <div class="order-id">
                                <i class="fas fa-hashtag"></i>
                                {{ $order->transaction_id }}
                            </div>
                            <div class="order-date">
                                <i class="far fa-calendar-alt"></i>
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                        <div class="order-status status-{{ $order->status }}">
                            @if($order->status === 'pending')
                                <i class="fas fa-clock"></i> Menunggu
                            @elseif($order->status === 'dalam pengantaran')
                                <i class="fas fa-shipping-fast"></i> Dalam Pengantaran
                            @elseif($order->status === 'processing')
                                <i class="fas fa-spinner"></i> Diproses
                            @elseif($order->status === 'success' || $order->status === 'completed')
                                <i class="fas fa-check-circle"></i> Selesai
                            @else
                                <i class="fas fa-times-circle"></i> Dibatalkan
                            @endif
                        </div>
                    </div>

                    <div class="order-items">
                        @foreach($order->items->take(2) as $item)
                            <div class="order-item">
                                <div class="item-image">
                                    <i class="fas fa-prescription-bottle-alt"></i>
                                </div>
                                <div class="item-details">
                                    <div class="item-name">{{ $item->medicine->name }}</div>
                                    <div class="item-qty">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                </div>
                                <div class="item-price">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                        
                        @if($order->items->count() > 2)
                            <div style="color: #6b7280; font-size: 13px; padding: 5px 0;">
                                <i class="fas fa-plus"></i> {{ $order->items->count() - 2 }} produk lainnya
                            </div>
                        @endif
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            <span class="total-label">Total Pembayaran:</span>
                            <span class="total-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="order-actions">
                            <a href="/orders/{{ $order->id }}" class="btn-detail">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>Belum Ada Transaksi</h3>
                    <p>Anda belum memiliki riwayat transaksi. Yuk mulai belanja!</p>
                    <a href="/products" class="btn-shop">
                        <i class="fas fa-shopping-cart"></i> Mulai Belanja
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
            <div class="pagination">
                {{ $orders->links('pagination::simple-default') }}
            </div>
        @endif
    </div>

    <div style="height: 50px;"></div>
</body>
</html>
