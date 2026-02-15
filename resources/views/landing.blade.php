<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MediCare+ - Solusi Obat Terpercaya & Aman</title>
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

        .nav-links a:hover {
            color: #10B981;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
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
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            position: relative;
        }

        .cart-item-info {
            flex: 1;
            padding-right: 10px;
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


        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #E0F2FE 0%, #F0FDF4 100%);
            padding: 80px 0;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #1F2937;
        }

        .hero h1 .text-green {
            color: #10B981;
        }

        .hero h1 .text-blue {
            color: #3B82F6;
        }

        .hero-description {
            color: #6B7280;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .btn-primary {
            background: #10B981;
            color: white;
            padding: 14px 30px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #059669;
        }

        .btn-secondary {
            background: white;
            color: #3B82F6;
            padding: 14px 30px;
            border-radius: 8px;
            border: 2px solid #3B82F6;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: #3B82F6;
            color: white;
        }

        .hero-features {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6B7280;
            font-size: 14px;
        }

        .feature-item i {
            color: #10B981;
            font-size: 16px;
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            max-width: 450px;
            width: 100%;
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.1));
        }

        /* Search Section */
        .search-section {
            padding: 60px 0;
            text-align: center;
        }

        .search-section h2 {
            font-size: 32px;
            margin-bottom: 30px;
            color: #1F2937;
        }

        .search-box {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            padding: 15px 20px;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn-search {
            background: #10B981;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-search:hover {
            background: #059669;
        }

        /* Categories Section */
        .categories-section {
            padding: 60px 0;
            background: #F9FAFB;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-size: 32px;
            color: #1F2937;
            margin-bottom: 10px;
        }

        .section-header p {
            color: #6B7280;
            font-size: 16px;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .category-card {
            background: white;
            padding: 40px 20px;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .category-card:nth-child(1) .category-icon {
            background: #DBEAFE;
            color: #3B82F6;
        }

        .category-card:nth-child(2) .category-icon {
            background: #FED7AA;
            color: #F97316;
        }

        .category-card:nth-child(3) .category-icon {
            background: #FBE3E7;
            color: #EC4899;
        }

        .category-card:nth-child(4) .category-icon {
            background: #D1FAE5;
            color: #10B981;
        }

        .category-card h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #1F2937;
        }

        .category-card p {
            color: #9CA3AF;
            font-size: 14px;
        }

        /* Products Section */
        .products-section {
            padding: 60px 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: #F9FAFB;
            border-radius: 8px;
        }

        .product-image i {
            font-size: 80px;
            color: #E5E7EB;
        }

        .product-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1F2937;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }

        .stars {
            color: #FBBF24;
            font-size: 14px;
        }

        .rating-count {
            color: #9CA3AF;
            font-size: 12px;
        }

        .product-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .price {
            font-size: 20px;
            font-weight: 700;
            color: #10B981;
        }

        .old-price {
            color: #9CA3AF;
            text-decoration: line-through;
            font-size: 14px;
        }

        .btn-add-cart {
            width: 100%;
            background: #10B981;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-add-cart:hover {
            background: #059669;
        }

        /* Why Choose Section */
        .why-choose-section {
            padding: 60px 0;
            background: #F9FAFB;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .feature-card {
            text-align: center;
        }

        .feature-card-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .feature-card:nth-child(1) .feature-card-icon {
            background: #D1FAE5;
            color: #10B981;
        }

        .feature-card:nth-child(2) .feature-card-icon {
            background: #DBEAFE;
            color: #3B82F6;
        }

        .feature-card:nth-child(3) .feature-card-icon {
            background: #FBE3E7;
            color: #EC4899;
        }

        .feature-card:nth-child(4) .feature-card-icon {
            background: #D1FAE5;
            color: #10B981;
        }

        .feature-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #1F2937;
        }

        .feature-card p {
            color: #6B7280;
            font-size: 14px;
            line-height: 1.6;
        }

        /* How to Order Section */
        .how-to-order-section {
            padding: 60px 0;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 50px;
        }

        .step-card {
            text-align: center;
        }

        .step-number {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: white;
        }

        .step-card:nth-child(1) .step-number {
            background: #10B981;
        }

        .step-card:nth-child(2) .step-number {
            background: #3B82F6;
        }

        .step-card:nth-child(3) .step-number {
            background: #06B6D4;
        }

        .step-icon {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .step-card:nth-child(1) .step-icon {
            color: #10B981;
        }

        .step-card:nth-child(2) .step-icon {
            color: #3B82F6;
        }

        .step-card:nth-child(3) .step-icon {
            color: #06B6D4;
        }

        .step-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #1F2937;
        }

        .step-card p {
            color: #6B7280;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 60px 0;
            background: #F9FAFB;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .testimonial-stars {
            color: #FBBF24;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .testimonial-text {
            color: #6B7280;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #E5E7EB;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #6B7280;
        }

        .author-info h4 {
            font-size: 16px;
            color: #1F2937;
            margin-bottom: 2px;
        }

        .author-info p {
            font-size: 13px;
            color: #9CA3AF;
        }

        /* Footer */
        footer {
            background: #1F2937;
            color: white;
            padding: 50px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 30px;
        }

        .footer-about h3 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .footer-about p {
            color: #9CA3AF;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .footer-contact p {
            color: #9CA3AF;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .footer-section h4 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #9CA3AF;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #10B981;
        }

        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 20px;
            text-align: center;
            color: #9CA3AF;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content {
                grid-template-columns: 1fr;
            }

            .categories-grid,
            .products-grid,
            .features-grid,
            .steps-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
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
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="/products">Produk</a></li>
            </ul>
            <div class="nav-actions">
                <i class="fas fa-search"></i>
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

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>
                        Solusi Obat <span class="text-green">Terpercaya</span> & <br>
                        <span class="text-blue">Aman</span>
                    </h1>
                    <p class="hero-description">
                        Dapatkan obat-obatan berkualitas dengan konsultasi dokter profesional. 
                        Pengiriman cepat ke seluruh Indonesia dengan jaminan 100% original.
                    </p>
                    <div class="hero-buttons">
                        <a href="#produk" class="btn-primary">Beli Sekarang</a>
                    </div>
                    <div class="hero-features">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>100% Original</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Pengiriman Cepat</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Apotek Bersertifikat</span>
                        </div>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="{{ asset('images/doctor-illustration.png') }}" alt="Doctor Illustration">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section" id="produk">
        <div class="container">
            <div class="section-header">
                <h2>Kategori Produk</h2>
                <p>Pilih kategori obat sesuai kebutuhan Anda</p>
            </div>
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <h3>Obat Flu</h3>
                    <p>520+ Produk</p>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h3>Vitamin</h3>
                    <p>687+ Produk</p>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h3>Obat Anak</h3>
                    <p>891+ Produk</p>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Obat Herbal</h3>
                    <p>487+ Produk</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="section-header">
                <h2>Produk Terlaris</h2>
                <p>Obat-obatan pilihan terbaik dengan kualitas terjamin</p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-prescription-bottle-alt"></i>
                    </div>
                    <div class="product-name">Paracetamol 500mg</div>
                    <div class="product-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(4.8)</span>
                    </div>
                    <div class="product-price">
                        <span class="price">Rp 12.000</span>
                        <span class="old-price">Rp 16.000</span>
                    </div>
                    <button class="btn-add-cart">+ Tambah ke Keranjang</button>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-capsules"></i>
                    </div>
                    <div class="product-name">Vitamin C 1000mg</div>
                    <div class="product-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(4.9)</span>
                    </div>
                    <div class="product-price">
                        <span class="price">Rp 45.000</span>
                        <span class="old-price">Rp 55.000</span>
                    </div>
                    <button class="btn-add-cart">+ Tambah ke Keranjang</button>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-tablets"></i>
                    </div>
                    <div class="product-name">Antasida Tablet</div>
                    <div class="product-rating">
                        <span class="stars">★★★★☆</span>
                        <span class="rating-count">(4.6)</span>
                    </div>
                    <div class="product-price">
                        <span class="price">Rp 18.000</span>
                        <span class="old-price">Rp 22.000</span>
                    </div>
                    <button class="btn-add-cart">+ Tambah ke Keranjang</button>
                </div>
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-prescription-bottle"></i>
                    </div>
                    <div class="product-name">Obat Batuk Sirup</div>
                    <div class="product-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-count">(4.7)</span>
                    </div>
                    <div class="product-price">
                        <span class="price">Rp 25.000</span>
                        <span class="old-price">Rp 30.000</span>
                    </div>
                    <button class="btn-add-cart">+ Tambah ke Keranjang</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-header">
                <h2>Mengapa Memilih MediCare+?</h2>
                <p>Kepercayaan dan keamanan adalah prioritas utama kami</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-card-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>100% Original</h3>
                    <p>Semua produk dijamin keasliannya dari distributor resmi</p>
                </div>
                <div class="feature-card">
                    <div class="feature-card-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Pengiriman Cepat</h3>
                    <p>Pengiriman same day untuk wilayah Jakarta dan sekitarnya</p>
                </div>
                <div class="feature-card">
                    <div class="feature-card-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Apotek Bersertifikat</h3>
                    <p>Dikelola oleh apoteker bersertifikat dengan standar internasional</p>
                </div>
                <div class="feature-card">
                    <div class="feature-card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Pembayaran Aman</h3>
                    <p>Sistem pembayaran terenkripsi dengan berbagai metode pilihan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Order Section -->
    <section class="how-to-order-section">
        <div class="container">
            <div class="section-header">
                <h2>Cara Pemesanan</h2>
                <p>Proses mudah dalam 3 langkah sederhana</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="fas fa-capsules"></i>
                    </div>
                    <h3>Pilih Obat</h3>
                    <p>Cari dan pilih obat yang Anda butuhkan dari katalog lengkap kami</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>Checkout</h3>
                    <p>Lakukan pembayaran dengan metode yang paling nyaman</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Pengiriman Cepat</h3>
                    <p>Terima obat Anda dengan pengiriman cepat dan aman</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2>Testimoni Pelanggan</h2>
                <p>Kepuasan pelanggan adalah prioritas utama kami</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">
                        "Pelayanan sangat memuaskan, obat asli dan pengiriman cepat. 
                        Sangat membantu di masa pandemi seperti ini."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Budi Santoso</h4>
                            <p>Jakarta</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">
                        "Konsultasi dengan dokternya sangat membantu, harga juga 
                        terjangkau. Pasti akan pesan lagi di sini."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Ahmad Pratama</h4>
                            <p>Bandung</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">
                        "Apotek online terbaik yang pernah saya coba. Obat untuk 
                        anak terjamin keasliannya."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Rina Sari</h4>
                            <p>Surabaya</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <div class="logo" style="color: white; margin-bottom: 20px;">
                        <i class="fas fa-plus-square"></i>
                        <span>MediCare+</span>
                    </div>
                    <p>
                        Apotek online terpercaya dengan jaminan produk original dan pelayanan terbaik untuk kesehatan Anda.
                    </p>
                    <div class="footer-contact">
                        <p>Jl. Kesehatan No.123, Jakarta</p>
                        <p>Telp: 021-1234-5678</p>
                        <p>Email: info@medicare.id</p>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Layanan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Obat Resep</a></li>
                        <li><a href="#">Obat Bebas</a></li>
                        <li><a href="#">Konsultasi Dokter</a></li>
                        <li><a href="#">Vitamin & Suplemen</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Bantuan</h4>
                    <ul class="footer-links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Cara Pemesanan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <ul class="footer-links">
                        <li><a href="tel:02112345678"><i class="fas fa-phone"></i> 021-1234-5678</a></li>
                        <li><a href="mailto:info@medicare.id"><i class="fas fa-envelope"></i> info@medicare.id</a></li>
                        <li><a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 MediCare+. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleCart(event) {
            event.stopPropagation();
            const cartMenu = document.getElementById('cartMenu');
            cartMenu.classList.toggle('active');
        }

        // Close cart when clicking outside
        document.addEventListener('click', function(event) {
            const cartMenu = document.getElementById('cartMenu');
            const cartDropdown = document.querySelector('.cart-dropdown');
            
            if (!cartDropdown.contains(event.target)) {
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
                                        <div class="cart-item-qty">${item.quantity}x @ Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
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

        function toggleProfile(event) {
            event.stopPropagation();
            const profileMenu = document.getElementById('profileMenu');
            profileMenu.classList.toggle('active');
        }

        // Close profile menu when clicking outside
        document.addEventListener('click', function(event) {
            const profileMenu = document.getElementById('profileMenu');
            const profileDropdown = document.querySelector('.profile-dropdown');
            
            if (profileDropdown && !profileDropdown.contains(event.target)) {
                profileMenu.classList.remove('active');
            }
        });

        // Add to cart function
        function addToCart(medicineId, medicineName) {
            // Check if logged in
            const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
            
            if (!isLoggedIn) {
                window.location.href = '/login';
                return;
            }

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
    </script>
</body>
</html>
