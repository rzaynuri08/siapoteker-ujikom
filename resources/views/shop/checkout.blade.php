<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - MediCare+</title>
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

        /* Main Content */
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
            margin-bottom: 50px;
        }

        .checkout-form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #10B981;
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .payment-methods {
            display: grid;
            gap: 15px;
        }

        .payment-option {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .payment-option:hover {
            border-color: #10B981;
            background: #f0fdf4;
        }

        .payment-option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .payment-option.selected {
            border-color: #10B981;
            background: #f0fdf4;
        }

        .payment-info {
            flex: 1;
        }

        .payment-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .payment-desc {
            font-size: 12px;
            color: #6b7280;
        }

        /* Order Summary */
        .order-summary {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .cart-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            background: #f9fafb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .item-image i {
            font-size: 35px;
            color: #e5e7eb;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .item-qty {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .item-price {
            font-weight: 700;
            color: #10B981;
            font-size: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 14px;
            color: #6b7280;
        }

        .summary-row.total {
            border-top: 2px solid #e5e7eb;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
        }

        .summary-row.total .amount {
            color: #10B981;
        }

        .btn-checkout {
            width: 100%;
            background: #10B981;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
        }

        .btn-checkout:hover {
            background: #059669;
        }

        .btn-checkout:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .secure-checkout {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            margin-top: 15px;
        }

        .secure-checkout i {
            color: #10B981;
            margin-right: 5px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10B981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .loading.active {
            display: block;
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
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
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="color: #6b7280; font-size: 14px;">
                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                </div>
            </div>
        </nav>
    </header>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <ul class="breadcrumb-list">
                <li><a href="/">Beranda</a></li>
                <li><i class="fas fa-chevron-right"></i></li>
                <li><a href="/products">Produk</a></li>
                <li><i class="fas fa-chevron-right"></i></li>
                <li>Checkout</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div id="alertContainer"></div>

        <div class="checkout-container">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <h1 class="section-title">
                    <i class="fas fa-shipping-fast"></i> Informasi Pengiriman
                </h1>

                <form id="checkoutForm">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-input" name="name" value="{{ Auth::user()->name }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="tel" class="form-input" name="phone" placeholder="08123456789" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" name="email" value="{{ Auth::user()->email }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap Pengiriman</label>
                        <textarea class="form-textarea" name="shipping_address" placeholder="Masukkan alamat lengkap termasuk kode pos" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan Pesanan (Opsional)</label>
                        <textarea class="form-textarea" name="notes" placeholder="Contoh: Jangan dibunyikan bel, silahkan telepon" rows="3"></textarea>
                    </div>

                    <h2 class="section-title" style="margin-top: 30px;">
                        <i class="fas fa-credit-card"></i> Metode Pembayaran
                    </h2>

                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <div class="payment-info">
                                <div class="payment-name">
                                    <i class="fas fa-money-bill-wave"></i> Cash on Delivery (COD)
                                </div>
                                <div class="payment-desc">Bayar saat barang diterima</div>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="transfer">
                            <div class="payment-info">
                                <div class="payment-name">
                                    <i class="fas fa-university"></i> Transfer Bank
                                </div>
                                <div class="payment-desc">BCA, Mandiri, BNI, BRI</div>
                            </div>
                        </label>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <h2 class="section-title">
                    <i class="fas fa-shopping-bag"></i> Ringkasan Pesanan
                </h2>

                <div id="cartItemsList">
                    @foreach($cartItems as $item)
                        <div class="cart-item">
                            <div class="item-image">
                                <i class="fas fa-prescription-bottle-alt"></i>
                            </div>
                            <div class="item-details">
                                <div class="item-name">{{ $item->medicine->name }}</div>
                                <div class="item-qty">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                <div class="item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 20px;">
                    <!-- Discount Code Dropdown -->
                    <div style="margin-bottom: 20px; padding: 15px; background: #f0fdf4; border-radius: 8px; border: 1px dashed #10B981;">
                        <label style="display: block; font-weight: 600; color: #1f2937; margin-bottom: 8px; font-size: 14px;">
                            <i class="fas fa-tag"></i> Kode Diskon
                        </label>
                        <select id="discountSelect" style="width: 100%; padding: 10px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 14px; cursor: pointer; margin-bottom: 10px;">
                            <option value="">Pilih Kode Diskon (Opsional)</option>
                            @foreach($discounts as $discount)
                                <option value="{{ $discount->code }}" 
                                    data-id="{{ $discount->id }}" 
                                    data-percent="{{ $discount->discount_percent }}"
                                    data-max="{{ $discount->max_discount_amount ?? 0 }}">
                                    {{ $discount->code }} - Diskon {{ $discount->discount_percent }}% 
                                    @if($discount->max_discount_amount)
                                        (Max Rp {{ number_format($discount->max_discount_amount, 0, ',', '.') }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <button type="button" onclick="applyDiscount()" id="applyDiscountBtn" style="width: 100%; padding: 10px; background: #10B981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px; transition: background 0.3s;">
                            <i class="fas fa-check-circle"></i> Gunakan Diskon
                        </button>
                        <div id="discountMessage" style="margin-top: 10px; font-size: 13px;"></div>
                    </div>

                    <div class="summary-row" id="subtotalRow">
                        <span>Subtotal</span>
                        <span id="subtotalAmount">Rp {{ number_format($cart->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row" id="discountRow" style="display: none; color: #10B981;">
                        <span>
                            <i class="fas fa-tag"></i> Diskon 
                            <span id="discountName"></span>
                        </span>
                        <span id="discountAmount">- Rp 0</span>
                    </div>
                    <div class="summary-row">
                        <span>Biaya Pengiriman</span>
                        <span>Rp 15.000</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Pembayaran</span>
                        <span class="amount" id="totalAmount">Rp {{ number_format($cart->total_amount + 15000, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="button" class="btn-checkout" onclick="processCheckout()">
                    <i class="fas fa-lock"></i> Buat Pesanan
                </button>

                <div class="secure-checkout">
                    <i class="fas fa-shield-alt"></i>
                    Transaksi Aman & Terpercaya
                </div>

                <div class="loading" id="loadingIndicator">
                    <i class="fas fa-spinner fa-spin" style="font-size: 24px; color: #10B981;"></i>
                    <p style="margin-top: 10px; color: #6b7280;">Memproses pesanan...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Payment method selection
        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                this.classList.add('selected');
            });
        });

        // Store discount data
        let appliedDiscount = null;

        // Apply discount code
        function applyDiscount() {
            const selectEl = document.getElementById('discountSelect');
            const code = selectEl.value.trim();
            const messageEl = document.getElementById('discountMessage');

            if (!code) {
                messageEl.innerHTML = '<span style="color: #ef4444;"><i class="fas fa-exclamation-circle"></i> Pilih kode diskon terlebih dahulu</span>';
                return;
            }

            // Show loading
            messageEl.innerHTML = '<span style="color: #6b7280;"><i class="fas fa-spinner fa-spin"></i> Memvalidasi kode...</span>';

            fetch('/apply-discount', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code: code })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    appliedDiscount = data.discount;
                    
                    // Show success message
                    messageEl.innerHTML = `<span style="color: #10B981;"><i class="fas fa-check-circle"></i> ${data.message}</span>`;
                    
                    // Update summary
                    document.getElementById('discountRow').style.display = 'flex';
                    document.getElementById('discountName').textContent = `(${data.discount.code} - ${data.discount.percent}%)`;
                    document.getElementById('discountAmount').textContent = `- Rp ${new Intl.NumberFormat('id-ID').format(data.discount_amount)}`;
                    document.getElementById('totalAmount').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(data.total)}`;
                    
                    // Disable select and button
                    document.getElementById('discountSelect').disabled = true;
                    document.getElementById('applyDiscountBtn').disabled = true;
                    document.getElementById('applyDiscountBtn').style.background = '#9ca3af';
                    document.getElementById('applyDiscountBtn').style.cursor = 'not-allowed';
                } else {
                    appliedDiscount = null;
                    messageEl.innerHTML = `<span style="color: #ef4444;"><i class="fas fa-times-circle"></i> ${data.message}</span>`;
                }
            })
            .catch(error => {
                appliedDiscount = null;
                messageEl.innerHTML = '<span style="color: #ef4444;"><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan</span>';
                console.error('Error:', error);
            });
        }

        // Process checkout
        function processCheckout() {
            const form = document.getElementById('checkoutForm');
            const formData = new FormData(form);
            const loading = document.getElementById('loadingIndicator');
            const checkoutBtn = document.querySelector('.btn-checkout');

            // Validate form
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Add discount data if applied
            if (appliedDiscount) {
                formData.append('discount_id', appliedDiscount.id);
                formData.append('discount_amount', appliedDiscount.amount);
            }

            // Show loading
            loading.classList.add('active');
            checkoutBtn.disabled = true;

            // Send request
            fetch('/checkout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                loading.classList.remove('active');
                
                if (data.message) {
                    showAlert('success', data.message);
                    
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = '/orders';
                    }, 2000);
                }
            })
            .catch(error => {
                loading.classList.remove('active');
                checkoutBtn.disabled = false;
                showAlert('error', 'Terjadi kesalahan saat memproses pesanan. Silahkan coba lagi.');
                console.error('Error:', error);
            });
        }

        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            alertContainer.innerHTML = `
                <div class="alert ${alertClass}">
                    <i class="fas ${icon}"></i>
                    <span>${message}</span>
                </div>
            `;

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Remove alert after 5 seconds
            setTimeout(() => {
                alertContainer.innerHTML = '';
            }, 5000);
        }
    </script>
</body>
</html>
