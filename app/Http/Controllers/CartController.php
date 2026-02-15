<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Get cart items for authenticated user
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['items' => [], 'total' => 0]);
        }

        $cart = $user->cart;
        
        if (!$cart) {
            return response()->json(['items' => [], 'total' => 0]);
        }

        $items = $cart->items()->with('medicine')->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'medicine_id' => $item->medicine_id,
                'medicine_name' => $item->medicine->name,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->subtotal,
            ];
        });

        return response()->json([
            'items' => $items,
            'total' => $cart->total_amount,
            'item_count' => $cart->items()->count(),
        ]);
    }

    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $medicine = Medicine::find($request->medicine_id);
        
        // Get or create cart
        $cart = $user->cart;
        if (!$cart) {
            $cart = Cart::create(['user_id' => $user->id]);
        }

        // Check if item already in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('medicine_id', $request->medicine_id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $cartItem->quantity += $request->quantity;
            $cartItem->subtotal = $cartItem->quantity * $cartItem->price;
            $cartItem->save();
        } else {
            // Create new cart item
            CartItem::create([
                'cart_id' => $cart->id,
                'medicine_id' => $request->medicine_id,
                'quantity' => $request->quantity,
                'price' => $medicine->price,
                'subtotal' => $request->quantity * $medicine->price,
            ]);
        }

        $cart->calculateTotal();

        return response()->json([
            'message' => 'Item berhasil ditambahkan ke keranjang', 
            'cart' => $cart
        ], 201);
    }

    /**
     * Apply discount code
     */
    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong'], 400);
        }

        // Find discount by code
        $discount = Discount::where('code', $request->code)
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$discount) {
            return response()->json(['success' => false, 'message' => 'Kode diskon tidak valid atau sudah kadaluarsa'], 400);
        }

        // Check max usage
        if ($discount->max_usage && $discount->usage_count >= $discount->max_usage) {
            return response()->json(['success' => false, 'message' => 'Kode diskon sudah mencapai batas penggunaan'], 400);
        }

        // Calculate discount amount
        $subtotal = $cart->total_amount;
        $discountAmount = ($subtotal * $discount->discount_percent) / 100;

        // Apply max discount limit if set
        if ($discount->max_discount_amount && $discountAmount > $discount->max_discount_amount) {
            $discountAmount = $discount->max_discount_amount;
        }

        $finalTotal = $subtotal - $discountAmount + 15000; // Add shipping

        return response()->json([
            'success' => true,
            'message' => 'Kode diskon berhasil diterapkan!',
            'discount' => [
                'id' => $discount->id,
                'name' => $discount->name,
                'code' => $discount->code,
                'percent' => $discount->discount_percent,
                'amount' => $discountAmount,
            ],
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'shipping' => 15000,
            'total' => $finalTotal,
        ]);
    }

    /**
     * Show checkout page
     */
    public function checkout()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/login');
        }

        $cart = $user->cart;
        
        if (!$cart || $cart->items()->count() === 0) {
            return redirect('/products')->with('error', 'Keranjang Anda kosong');
        }

        $cartItems = $cart->items()->with('medicine')->get();
        
        // Get active discounts
        $discounts = Discount::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->whereRaw('(max_usage IS NULL OR usage_count < max_usage)')
            ->orderBy('discount_percent', 'desc')
            ->get();
        
        return view('shop.checkout', compact('cart', 'cartItems', 'discounts'));
    }

    /**
     * Process checkout
     */
    public function processCheckout(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $cart = $user->cart;
        
        if (!$cart || $cart->items()->count() === 0) {
            return response()->json(['message' => 'Keranjang kosong'], 400);
        }

        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'payment_method' => 'required|string|in:cod,transfer',
            'notes' => 'nullable|string',
            'discount_id' => 'nullable|exists:discounts,id',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = $cart->total_amount;
            $shippingCost = 15000;
            $discountAmount = $request->discount_amount ?? 0;
            $totalAmount = $subtotal - $discountAmount + $shippingCost;

            // Generate transaction ID
            $transactionId = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

            // Create order
            $order = Order::create([
                'transaction_id' => $transactionId,
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'discount_id' => $request->discount_id,
                'discount_amount' => $discountAmount,
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'status' => 'pending',
                'ordered_at' => now(),
            ]);

            // Update discount usage count if discount applied
            if ($request->discount_id) {
                $discount = Discount::find($request->discount_id);
                if ($discount) {
                    $discount->increment('usage_count');
                }
            }

            // Create order items from cart items
            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_id' => $cartItem->medicine_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'subtotal' => $cartItem->subtotal,
                ]);

                // Reduce medicine stock
                $medicine = Medicine::find($cartItem->medicine_id);
                if ($medicine) {
                    $medicine->decrement('stock', $cartItem->quantity);
                }
            }

            // Clear cart after checkout
            $cart->items()->delete();
            $cart->total_amount = 0;
            $cart->save();

            DB::commit();

            return response()->json([
                'message' => 'Pesanan berhasil dibuat! ID Transaksi: ' . $transactionId,
                'order' => $order
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses pesanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $user = Auth::user();
        
        if (!$user || $cartItem->cart->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->quantity = $request->quantity;
        $cartItem->subtotal = $request->quantity * $cartItem->price;
        $cartItem->save();

        $cartItem->cart->calculateTotal();

        return response()->json(['message' => 'Cart item updated', 'item' => $cartItem]);
    }

    /**
     * Remove item from cart
     */
    public function remove(CartItem $cartItem)
    {
        $user = Auth::user();
        
        if (!$user || $cartItem->cart->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $cart = $cartItem->cart;
        $cartItem->delete();
        $cart->calculateTotal();

        return response()->json(['message' => 'Item removed from cart']);
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $cart = $user->cart;
        if ($cart) {
            CartItem::where('cart_id', $cart->id)->delete();
            $cart->total_amount = 0;
            $cart->save();
        }

        return response()->json(['message' => 'Cart cleared']);
    }
}
