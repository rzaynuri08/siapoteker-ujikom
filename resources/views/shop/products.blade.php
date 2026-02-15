<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Produk - MediCare+</title>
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

        /* Header & Navigation */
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

        .nav-links a:hover,
        .nav-links a.active {
            color: #10B981;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-input {
            padding: 10px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            width: 250px;
            font-size: 14px;
        }

        .nav-actions i {
            font-size: 20px;
            color: #666;
            cursor: pointer;
        }

        .cart-badge {
            position: relative;
        }

        .cart-badge::after {
            content: '2';
            position: absolute;
            top: -8px;
            right: -8px;
            background: #EF4444;
            color: white;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 10px;
        }

        .btn-login {
            background: #10B981;
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-login:hover {
            background: #059669;
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
        }

        .profile-toggle {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .profile-toggle:hover {
            background: #f3f4f6;
        }

        .profile-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #10B981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .profile-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
        }

        .profile-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            width: 220px;
            margin-top: 10px;
            z-index: 1000;
            animation: slideDown 0.3s ease-out;
        }

        .profile-menu.active {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-menu-header {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .profile-user-info h3 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .profile-user-info p {
            font-size: 12px;
            color: #9ca3af;
        }

        .profile-menu-item {
            padding: 12px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #374151;
            font-size: 14px;
            transition: all 0.3s;
            border-bottom: 1px solid #f3f4f6;
            cursor: pointer;
        }

        .profile-menu-item:hover {
            background: #f9fafb;
            color: #10B981;
        }

        .profile-menu-item i {
            width: 18px;
            text-align: center;
            color: #6b7280;
        }

        .profile-menu-item:hover i {
            color: #10B981;
        }

        .profile-menu-item.logout {
            color: #ef4444;
            border-bottom: none;
        }

        .profile-menu-item.logout:hover {
            background: #fee2e2;
        }

        .profile-menu-item.logout i {
            color: #ef4444;
        }

        /* Cart Dropdown */
        .cart-dropdown {
            position: relative;
        }

        .cart-toggle {
            cursor: pointer;
            font-size: 20px;
            color: #666;
            transition: color 0.3s;
        }

        .cart-toggle:hover {
            color: #10B981;
        }

        .cart-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            width: 350px;
            margin-top: 10px;
            z-index: 1000;
            animation: slideDown 0.3s ease-out;
        }

        .cart-menu.active {
            display: block;
        }

        .cart-header {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            color: #1f2937;
        }

        .cart-items {
            max-height: 400px;
            overflow-y: auto;
        }

        .cart-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            gap: 10px;
            align-items: center;
            font-size: 13px;
            position: relative;
        }

        .cart-item-info {
            flex: 1;
            padding-right: 10px;
        }

        .cart-item-qty-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f3f4f6;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .qty-btn {
            background: white;
            border: 1px solid #e5e7eb;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            transition: all 0.3s;
        }

        .qty-btn:hover {
            background: #10B981;
            color: white;
            border-color: #10B981;
        }

        .qty-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .qty-btn:disabled:hover {
            background: white;
            color: #6b7280;
            border-color: #e5e7eb;
        }

        .qty-value {
            min-width: 20px;
            text-align: center;
            font-weight: 600;
            color: #1f2937;
        }

        .cart-item-delete {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: all 0.3s;
            flex-shrink: 0;
            margin-left: 8px;
        }

        .cart-item-delete:hover {
            background: #ef4444;
            color: white;
        }

        .cart-item-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .cart-item-qty {
            color: #6b7280;
            font-size: 12px;
        }

        .cart-item-price {
            font-weight: 600;
            color: #10B981;
        }

        .cart-empty {
            padding: 40px 15px;
            text-align: center;
            color: #9ca3af;
            font-size: 13px;
        }

        .cart-empty i {
            font-size: 40px;
            display: block;
            margin-bottom: 10px;
            color: #e5e7eb;
        }

        .cart-footer {
            padding: 15px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-total {
            font-weight: 600;
            color: #1f2937;
        }

        .cart-total-amount {
            color: #10B981;
            font-size: 16px;
            font-weight: 700;
        }

        .btn-checkout {
            background: #10B981;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }

        .btn-checkout:hover {
            background: #059669;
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

        /* Main Container */
        .shop-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
        }

        /* Sidebar - Filter */
        .sidebar {
            background: white;
            padding: 20px;
            border-radius: 12px;
            height: fit-content;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .filter-section {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .filter-section:last-child {
            border-bottom: none;
        }

        .filter-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-reset {
            color: #10B981;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
        }

        .filter-reset:hover {
            text-decoration: underline;
        }

        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .filter-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-item input[type="checkbox"],
        .filter-item input[type="radio"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .filter-item label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex: 1;
            cursor: pointer;
            font-size: 14px;
            color: #6b7280;
        }

        .filter-count {
            font-size: 12px;
            color: #9ca3af;
        }

        .price-range {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 10px;
        }

        .price-range input {
            width: 70px;
            padding: 8px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 13px;
        }

        /* Main Content */
        .main-content {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* Header Bar */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .content-title {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
        }

        .product-count {
            color: #6b7280;
            font-size: 14px;
        }

        .sort-select {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .view-toggle {
            display: flex;
            gap: 8px;
        }

        .view-btn {
            width: 35px;
            height: 35px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            transition: all 0.3s;
        }

        .view-btn.active {
            background: #10B981;
            color: white;
            border-color: #10B981;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .product-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            position: relative;
        }

        .product-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transform: translateY(-3px);
        }

        .product-image {
            position: relative;
            width: 100%;
            height: 180px;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image i {
            font-size: 70px;
            color: #e5e7eb;
        }

        .discount-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ef4444;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .new-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #10B981;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .product-content {
            padding: 15px;
        }

        .product-category {
            font-size: 12px;
            color: #10B981;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
            line-height: 1.4;
            min-height: 32px;
        }

        .product-description {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
        }

        .stars {
            color: #fbbf24;
            font-size: 12px;
        }

        .rating-count {
            color: #9ca3af;
            font-size: 11px;
        }

        .product-price {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
        }

        .current-price {
            font-size: 18px;
            font-weight: 700;
            color: #10B981;
        }

        .original-price {
            font-size: 13px;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .btn-add-cart {
            width: 100%;
            background: #10B981;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-add-cart:hover {
            background: #059669;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .pagination-link {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            text-decoration: none;
            color: #6b7280;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pagination-link:hover,
        .pagination-link.active {
            background: #10B981;
            color: white;
            border-color: #10B981;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .shop-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .search-input {
                display: none;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <div class="logo">
                <i class="fas fa-plus-square"></i>
                <span>MediCare+</span>
            </div>
            <ul class="nav-links">
                <li><a href="/">Beranda</a></li>
                <li><a href="/products" class="active">Produk</a></li>
            </ul>
            <div class="nav-actions">
                <form action="{{ route('products.index') }}" method="GET" id="searchForm" style="display: flex; align-items: center; gap: 10px;">
                    <input type="text" 
                        class="search-input" 
                        name="search" 
                        placeholder="Cari obat, vitamin, suplemen..."
                        value="{{ request('search') }}"
                        id="searchInput">
                    <button type="submit" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-search" style="font-size: 20px; color: #666;"></i>
                    </button>
                    @if(request('search'))
                        <button type="button" onclick="clearSearch()" style="background: none; border: none; cursor: pointer;" title="Clear search">
                            <i class="fas fa-times" style="font-size: 18px; color: #ef4444;"></i>
                        </button>
                    @endif
                    @foreach(request()->except(['search', 'page']) as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                </form>
                <div class="cart-dropdown">
                    <i class="fas fa-shopping-cart cart-toggle" onclick="toggleCart(event)"></i>
                    <div class="cart-menu" id="cartMenu">
                        <div class="cart-header">
                            <i class="fas fa-shopping-cart"></i> Keranjang Saya
                        </div>
                        <div class="cart-items" id="cartItems">
                            <div class="cart-empty">
                                <i class="fas fa-shopping-bag"></i>
                                <p>Keranjang Anda kosong</p>
                            </div>
                        </div>
                        <div class="cart-footer">
                            <div>
                                <div class="cart-total">Total:</div>
                                <div class="cart-total-amount" id="cartTotal">Rp 0</div>
                            </div>
                            <button class="btn-checkout" onclick="goToCheckout()">Checkout</button>
                        </div>
                    </div>
                </div>
                @auth
                    <div class="profile-dropdown">
                        <div class="profile-toggle" onclick="toggleProfile(event)">
                            <div class="profile-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="profile-name">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down" style="font-size: 12px; color: #6b7280;"></i>
                        </div>
                        <div class="profile-menu" id="profileMenu">
                            <div class="profile-menu-header">
                                <div class="profile-user-info">
                                    <h3>{{ Auth::user()->name }}</h3>
                                    <p>{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            <a href="/profile" class="profile-menu-item">
                                <i class="fas fa-user-circle"></i>
                                <span>Profil Saya</span>
                            </a>
                            <a href="/orders" class="profile-menu-item">
                                <i class="fas fa-receipt"></i>
                                <span>Riwayat Transaksi</span>
                            </a>
                            <a href="/change-password" class="profile-menu-item">
                                <i class="fas fa-key"></i>
                                <span>Ganti Password</span>
                            </a>
                            <form action="{{ route('logout') }}" method="POST" style="display: contents;">
                                @csrf
                                <button type="submit" class="profile-menu-item logout" style="border: none; background: none; cursor: pointer; width: 100%; text-align: left;">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="btn-login">Masuk</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <ul class="breadcrumb-list">
                <li><a href="/">Beranda</a></li>
                <li><i class="fas fa-chevron-right"></i></li>
                <li>Produk</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="shop-container">
            <!-- Sidebar Filter -->
            <aside class="sidebar">
                <!-- Category Filter -->
                <div class="filter-section">
                    <div class="filter-title">
                        Kategori
                        <a href="{{ url('/products') }}" class="filter-reset">Reset</a>
                    </div>
                    <div class="filter-options">
                        @foreach($categories as $category)
                            <div class="filter-item">
                                <input type="checkbox" 
                                    id="cat{{ $category->id }}" 
                                    name="category" 
                                    value="{{ $category->id }}"
                                    {{ in_array($category->id, $selectedCategories ?? []) ? 'checked' : '' }}>
                                <label for="cat{{ $category->id }}">
                                    <span>{{ $category->name }}</span>
                                    <span class="filter-count">{{ $category->medicines_count }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

            <!-- Main Products Area -->
            <main class="main-content">
                <!-- Header Bar -->
                <div class="content-header">
                    <div>
                        <h1 class="content-title">Semua Produk</h1>
                        <span class="product-count">{{ $products->total() }} produk ditemukan</span>
                    </div>
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <select class="sort-select">
                            <option value="terbaru">Urutkan: Terbaru</option>
                            <option value="harga_rendah">Harga Terendah</option>
                            <option value="harga_tinggi">Harga Tertinggi</option>
                        </select>
                        <div class="view-toggle">
                            <button class="view-btn active" title="Grid View">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn" title="List View">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="products-grid">
                    @forelse($products as $product)
                        <div class="product-card">
                            <div class="product-image">
                                <i class="fas fa-prescription-bottle-alt"></i>
                                @if($product->stock < $product->min_stock)
                                    <div class="discount-badge">-15%</div>
                                @else
                                    <div class="new-badge">Baru</div>
                                @endif
                            </div>
                            <div class="product-content">
                                <div class="product-category">{{ $product->category->name ?? 'Obat' }}</div>
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-description">{{ Str::limit($product->composition, 40) }}</div>
                                <div class="product-rating">
                                    <span class="stars">★★★★★</span>
                                    <span class="rating-count">(4.7)</span>
                                </div>
                                <div class="product-price">
                                    <span class="current-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    <span class="original-price">Rp {{ number_format($product->price * 1.2, 0, ',', '.') }}</span>
                                </div>
                                @auth
                                    <button class="btn-add-cart" onclick="addToCart({{ $product->id }}, '{{ $product->name }}')">
                                        <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                                    </button>
                                @else
                                    <a href="/login" class="btn-add-cart" style="text-decoration: none;">
                                        <i class="fas fa-sign-in-alt"></i> Login untuk Membeli
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #9ca3af;">
                            <i class="fas fa-box-open" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                            <p>Tidak ada produk yang ditemukan</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="pagination-container">
                    {{ $products->links('pagination::tailwind') }}
                </div>
            </main>
        </div>
    </div>

    <script>
        // Clear search function
        function clearSearch() {
            const searchInput = document.getElementById('searchInput');
            searchInput.value = '';
            const form = document.getElementById('searchForm');
            form.submit();
        }

        // Search on Enter key
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        document.getElementById('searchForm').submit();
                    }
                });
            }
        });

        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterInputs = document.querySelectorAll('input[name="category"], input[name="brand"], input[name="rating"]');

            function applyFilters() {
                const params = new URLSearchParams();

                // Category filters - support multiple
                document.querySelectorAll('input[name="category"]:checked').forEach(el => {
                    params.append('category[]', el.value);
                });

                // Get current sort if exists
                const currentSort = new URLSearchParams(window.location.search).get('sort');
                if (currentSort) {
                    params.set('sort', currentSort);
                }

                window.location.href = '/products?' + params.toString();
            }

            filterInputs.forEach(input => {
                input.addEventListener('change', applyFilters);
            });

            // Sort functionality
            const sortSelect = document.querySelector('.sort-select');
            if (sortSelect) {
                // Set current sort value
                const currentSort = new URLSearchParams(window.location.search).get('sort');
                if (currentSort) {
                    sortSelect.value = currentSort;
                }

                sortSelect.addEventListener('change', function(e) {
                    const params = new URLSearchParams(window.location.search);
                    params.set('sort', e.target.value);
                    window.location.href = '/products?' + params.toString();
                });
            }
        });

        // Cart functions
        function toggleCart(event) {
            event.stopPropagation();
            const cartMenu = document.getElementById('cartMenu');
            cartMenu.classList.toggle('active');
        }

        // Close cart when clicking outside
        document.addEventListener('click', function(event) {
            const cartMenu = document.getElementById('cartMenu');
            const cartDropdown = document.querySelector('.cart-dropdown');
            
            if (cartDropdown && !cartDropdown.contains(event.target)) {
                cartMenu.classList.remove('active');
            }
        });

        // Load cart on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadCart();
        });

        function loadCart() {
            const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
            
            if (!isLoggedIn) {
                return;
            }

            fetch('/cart')
                .then(response => response.json())
                .then(data => {
                    const cartItems = document.getElementById('cartItems');
                    const cartTotal = document.getElementById('cartTotal');

                    if (data.items.length === 0) {
                        cartItems.innerHTML = `
                            <div class="cart-empty">
                                <i class="fas fa-shopping-bag"></i>
                                <p>Keranjang Anda kosong</p>
                            </div>
                        `;
                        cartTotal.textContent = 'Rp 0';
                    } else {
                        let html = '';
                        data.items.forEach(item => {
                            html += `
                                <div class="cart-item">
                                    <div class="cart-item-info">
                                        <div class="cart-item-name">${item.medicine_name}</div>
                                        <div class="cart-item-qty">Rp ${new Intl.NumberFormat('id-ID').format(item.price)} / unit</div>
                                    </div>
                                    <div class="cart-item-qty-controls">
                                        <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity - 1}, event)" ${item.quantity <= 1 ? 'disabled' : ''}>-</button>
                                        <span class="qty-value">${item.quantity}</span>
                                        <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity + 1}, event)">+</button>
                                    </div>
                                    <div class="cart-item-price">Rp ${new Intl.NumberFormat('id-ID').format(item.subtotal)}</div>
                                    <button class="cart-item-delete" onclick="removeCartItem(${item.id}, event)" title="Hapus item">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            `;
                        });
                        cartItems.innerHTML = html;
                        cartTotal.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(data.total));
                    }
                })
                .catch(error => console.error('Error loading cart:', error));
        }

        function goToCheckout() {
            window.location.href = '/checkout';
        }

        // Remove item from cart
        function removeCartItem(itemId, event) {
            event.stopPropagation();
            
            if (!confirm('Hapus item dari keranjang?')) {
                return;
            }

            fetch(`/cart/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    showNotification('success', 'Item berhasil dihapus dari keranjang');
                    loadCart();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Gagal menghapus item');
            });
        }

        // Update quantity
        function updateQuantity(itemId, newQuantity, event) {
            event.stopPropagation();
            
            if (newQuantity < 1) {
                return;
            }

            fetch(`/cart/${itemId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    quantity: newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    loadCart();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Gagal mengubah jumlah');
            });
        }

        // Add to cart function
        function addToCart(medicineId, medicineName) {
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    medicine_id: medicineId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    // Show success notification
                    showNotification('success', data.message);
                    // Reload cart
                    loadCart();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Gagal menambahkan ke keranjang');
            });
        }

        // Show notification
        function showNotification(type, message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 80px;
                right: 20px;
                background: ${type === 'success' ? '#10B981' : '#EF4444'};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 9999;
                animation: slideIn 0.3s ease-out;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 10px;
            `;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-in';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Profile dropdown functions
        function toggleProfile(event) {
            event.stopPropagation();
            const profileMenu = document.getElementById('profileMenu');
            profileMenu.classList.toggle('active');
        }

        document.addEventListener('click', function(event) {
            const profileMenu = document.getElementById('profileMenu');
            const profileDropdown = document.querySelector('.profile-dropdown');
            
            if (profileDropdown && !profileDropdown.contains(event.target)) {
                profileMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>
