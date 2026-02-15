<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Medicine;
use Illuminate\Http\Request;

class SalesHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')
            ->latest('created_at')
            ->paginate(10);
        return view('admin.sales-history.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.medicine', 'user');
        return view('admin.sales-history.show', compact('order'));
    }

    public function accept(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pesanan dengan status pending yang dapat diterima.');
        }

        $order->update(['status' => 'dalam pengantaran']);

        return redirect()->route('sales-history.show', $order)->with('success', 'Pesanan berhasil diterima dan sedang dalam pengantaran.');
    }

    public function decline(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pesanan dengan status pending yang dapat ditolak.');
        }

        // Restore stock for all items in this order
        foreach ($order->items as $item) {
            $medicine = Medicine::find($item->medicine_id);
            if ($medicine) {
                $medicine->increment('stock', $item->quantity);
            }
        }

        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('sales-history.show', $order)->with('success', 'Pesanan berhasil ditolak.');
    }
}
