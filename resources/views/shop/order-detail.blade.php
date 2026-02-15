<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #{{ $order->transaction_id }} - MediCare+</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
            margin-bottom: 30px;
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

        .back-btn {
            color: #10B981;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }

        .back-btn:hover {
            color: #059669;
        }

        /* Order Header */
        .order-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .order-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .title-left h1 {
            font-size: 24px;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .order-date {
            color: #6b7280;
            font-size: 14px;
        }

        .order-status {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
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

        .order-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .meta-item {
            display: flex;
            gap: 12px;
        }

        .meta-icon {
            width: 40px;
            height: 40px;
            background: #f0fdf4;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #10B981;
            flex-shrink: 0;
        }

        .meta-content h3 {
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .meta-content p {
            font-size: 14px;
            color: #1f2937;
            font-weight: 600;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        /* Section */
        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        /* Order Items */
        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 70px;
            height: 70px;
            background: #f9fafb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .item-image i {
            font-size: 32px;
            color: #e5e7eb;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
            font-size: 15px;
        }

        .item-qty {
            color: #6b7280;
            font-size: 13px;
        }

        .item-price {
            font-weight: 700;
            color: #10B981;
            font-size: 15px;
            text-align: right;
        }

        /* Summary */
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 14px;
        }

        .summary-row.total {
            border-top: 2px solid #e5e7eb;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 700;
        }

        .summary-row.total .amount {
            color: #10B981;
        }

        /* Shipping Info */
        .info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 14px;
            color: #1f2937;
            font-weight: 500;
        }

        .payment-badge {
            display: inline-block;
            padding: 4px 10px;
            background: #f0fdf4;
            color: #10B981;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .order-action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }

        .order-action-btn.cancel {
            background: #ef4444;
            color: white;
        }

        .order-action-btn.cancel:hover {
            background: #dc2626;
        }

        .order-action-btn.arrived {
            background: #10B981;
            color: white;
        }

        .order-action-btn.arrived:hover {
            background: #059669;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .order-meta {
                grid-template-columns: 1fr;
            }

            .order-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
            <a href="/orders" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Notification -->
        @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ef4444;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif

        <!-- Order Header -->
        <div class="order-header">
            <div class="order-title">
                <div class="title-left">
                    <h1>Pesanan #{{ $order->transaction_id }}</h1>
                    <p class="order-date">
                        <i class="far fa-calendar-alt"></i> 
                        Dipesan pada {{ $order->created_at->format('d F Y, H:i') }} WIB
                    </p>
                </div>
                <div class="order-status status-{{ $order->status }}">
                    @if($order->status === 'pending')
                        <i class="fas fa-clock"></i> Menunggu Konfirmasi
                    @elseif($order->status === 'dalam pengantaran')
                        <i class="fas fa-shipping-fast"></i> Dalam Pengantaran
                    @elseif($order->status === 'processing')
                        <i class="fas fa-spinner"></i> Sedang Diproses
                    @elseif($order->status === 'success' || $order->status === 'completed')
                        <i class="fas fa-check-circle"></i> Selesai
                    @else
                        <i class="fas fa-times-circle"></i> Dibatalkan
                    @endif
                </div>
                @if($order->status === 'pending')
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="order-action-btn cancel">
                            <i class="fas fa-times-circle"></i> Batalkan Pesanan
                        </button>
                    </form>
                @elseif($order->status === 'dalam pengantaran')
                    <form action="{{ route('orders.mark-as-arrived', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin barang sudah sampai?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="order-action-btn arrived">
                            <i class="fas fa-check-circle"></i> Barang Sudah Sampai
                        </button>
                    </form>
                @endif
            </div>

            <div class="order-meta">
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="meta-content">
                        <h3>Metode Pembayaran</h3>
                        <p>
                            @if($order->payment_method === 'cod')
                                Cash on Delivery (COD)
                            @else
                                Transfer Bank
                            @endif
                        </p>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="meta-content">
                        <h3>Estimasi Pengiriman</h3>
                        <p>2-3 Hari Kerja</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Left Column: Order Items -->
            <div>
                <div class="section">
                    <h2 class="section-title">
                        <i class="fas fa-box"></i> Produk Pesanan
                    </h2>
                    @foreach($order->items as $item)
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
                </div>
            </div>

            <!-- Right Column: Summary & Shipping -->
            <div>
                <!-- Order Summary -->
                <div class="section" style="margin-bottom: 20px;">
                    <h2 class="section-title">
                        <i class="fas fa-receipt"></i> Ringkasan
                    </h2>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->total_amount + $order->discount_amount - 15000, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="summary-row" style="color: #10B981;">
                            <span>
                                <i class="fas fa-tag"></i> Diskon 
                                @if($order->discount)
                                    ({{ $order->discount->code }})
                                @endif
                            </span>
                            <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="summary-row">
                        <span>Biaya Pengiriman</span>
                        <span>Rp 15.000</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Pembayaran</span>
                        <span class="amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="section">
                    <h2 class="section-title">
                        <i class="fas fa-map-marker-alt"></i> Informasi Pengiriman
                    </h2>
                    <div class="info-item">
                        <div class="info-label">Penerima</div>
                        <div class="info-value">{{ $order->user->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">No. Telepon</div>
                        <div class="info-value">{{ $order->phone }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Alamat Pengiriman</div>
                        <div class="info-value">{{ $order->shipping_address }}</div>
                    </div>
                    @if($order->notes)
                        <div class="info-item">
                            <div class="info-label">Catatan</div>
                            <div class="info-value">{{ $order->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div style="height: 50px;"></div>
</body>
</html>
