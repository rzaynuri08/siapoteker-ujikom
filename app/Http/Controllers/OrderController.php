<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display customer's order history
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/login');
        }

        // Get all orders for the logged-in user with items
        $orders = Order::where('user_id', $user->id)
            ->with(['items.medicine'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('shop.orders', compact('orders'));
    }

    /**
     * Display specific order details
     */
    public function show(Order $order)
    {
        $user = Auth::user();
        
        // Ensure the order belongs to the logged-in user
        if (!$user || $order->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        $order->load(['items.medicine']);

        return view('shop.order-detail', compact('order'));
    }

    /**
     * Cancel pending order
     */
    public function cancel(Order $order)
    {
        $user = Auth::user();
        
        if (!$user || $order->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pesanan pending yang dapat dibatalkan.');
        }

        // Restore stock for all items in this order
        foreach ($order->items as $item) {
            $medicine = Medicine::find($item->medicine_id);
            if ($medicine) {
                $medicine->increment('stock', $item->quantity);
            }
        }

        $order->update(['status' => 'dibatalkan']);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Mark order as arrived
     */
    public function markAsArrived(Order $order)
    {
        $user = Auth::user();
        
        if (!$user || $order->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'dalam pengantaran') {
            return redirect()->back()->with('error', 'Hanya pesanan dalam pengantaran yang dapat ditandai selesai.');
        }

        $order->update(['status' => 'success']);

        return redirect()->back()->with('success', 'Pesanan berhasil diterima dan selesai.');
    }
}
