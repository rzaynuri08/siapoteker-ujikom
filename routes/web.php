<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ApotekerController;
use App\Http\Controllers\SalesHistoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LandingController::class, 'index']);
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Customer Authentication Routes
Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('customer.login')->middleware('guest');
Route::post('/login', [AuthController::class, 'customerLogin'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showCustomerRegister'])->name('customer.register')->middleware('guest');
Route::post('/register', [AuthController::class, 'customerRegister'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Authentication Routes
Route::get('/loginadmin', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/loginadmin', [AuthController::class, 'login'])->middleware('guest');

// Cart Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::patch('/cart/{cartItem}', [CartController::class, 'update']);
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove']);
    Route::post('/cart/clear', [CartController::class, 'clear']);
    
    // Discount
    Route::post('/apply-discount', [CartController::class, 'applyDiscount']);
    
    // Checkout Routes
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout']);
    
    // Order History Routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{order}/mark-as-arrived', [OrderController::class, 'markAsArrived'])->name('orders.mark-as-arrived');
});

// Admin & Apoteker Routes
Route::middleware(['auth', 'apoteker'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Medicines - Apoteker can view, create, edit, delete
    Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
    Route::get('/medicines/create', [MedicineController::class, 'create'])->name('medicines.create');
    Route::post('/medicines', [MedicineController::class, 'store'])->name('medicines.store');
    Route::get('/medicines/{medicine}/stock-detail', [MedicineController::class, 'stockDetail'])->name('medicines.stock-detail');
    Route::get('/medicines/{medicine}/edit', [MedicineController::class, 'edit'])->name('medicines.edit');
    Route::put('/medicines/{medicine}', [MedicineController::class, 'update'])->name('medicines.update');
    Route::delete('/medicines/{medicine}', [MedicineController::class, 'destroy'])->name('medicines.destroy');
    Route::delete('/medicines/batch/{batchId}', [MedicineController::class, 'deleteStockBatch'])->name('medicines.delete-batch');
    
    // Pembelian/Stok - Apoteker can view, create, edit (no delete)
    Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('pembelian.create');
    Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
    Route::get('/pembelian/{pembelian}/edit', [PembelianController::class, 'edit'])->name('pembelian.edit');
    Route::put('/pembelian/{pembelian}', [PembelianController::class, 'update'])->name('pembelian.update');
    
    // Customers - Apoteker can view and create
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{user}', [CustomerController::class, 'show'])->name('customers.show');
});

// Admin Only Routes (with delete permissions)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Only admin can delete pembelian
    Route::delete('/pembelian/{pembelian}', [PembelianController::class, 'destroy'])
        ->name('pembelian.destroy')
        ->middleware('admin');
    
    // Admin-only full CRUD for Suppliers, Discounts
    Route::resource('suppliers', SupplierController::class)->middleware('admin');
    Route::resource('discounts', DiscountController::class)->middleware('admin');
    
    // Admin-only Apoteker Management
    Route::get('/apoteker', [ApotekerController::class, 'index'])->name('apoteker.index')->middleware('admin');
    Route::get('/apoteker/create', [ApotekerController::class, 'create'])->name('apoteker.create')->middleware('admin');
    Route::post('/apoteker', [ApotekerController::class, 'store'])->name('apoteker.store')->middleware('admin');
    Route::get('/apoteker/{apoteker}', [ApotekerController::class, 'show'])->name('apoteker.show')->middleware('admin');
    Route::get('/apoteker/{apoteker}/edit', [ApotekerController::class, 'edit'])->name('apoteker.edit')->middleware('admin');
    Route::put('/apoteker/{apoteker}', [ApotekerController::class, 'update'])->name('apoteker.update')->middleware('admin');
    Route::delete('/apoteker/{apoteker}', [ApotekerController::class, 'destroy'])->name('apoteker.destroy')->middleware('admin');
    
    // Admin-only Sales History
    Route::get('/sales-history', [SalesHistoryController::class, 'index'])->name('sales-history.index')->middleware('admin');
    Route::get('/sales-history/{order}', [SalesHistoryController::class, 'show'])->name('sales-history.show')->middleware('admin');
    Route::patch('/sales-history/{order}/accept', [SalesHistoryController::class, 'accept'])->name('sales-history.accept')->middleware('admin');
    Route::patch('/sales-history/{order}/decline', [SalesHistoryController::class, 'decline'])->name('sales-history.decline')->middleware('admin');
});
