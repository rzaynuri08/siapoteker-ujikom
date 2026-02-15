<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Medicine;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Pembelian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRevenue = Order::where('status', 'selesai')
            ->sum('total_amount');
        
        $totalMedicines = Medicine::count();
        
        $totalSuppliers = Supplier::where('is_active', true)->count();
        
        $totalCustomers = User::where('role', 'customer')->count();

        // Grafik penjualan 7 hari terakhir
        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $sales = Order::whereDate('created_at', $date)
                ->where('status', 'selesai')
                ->sum('total_amount');
            $salesData[$date->format('D')] = $sales;
        }

        // Obat yang hampir kadaluarsa (90 hari ke depan)
        $expiringMedicines = Pembelian::with(['medicine', 'supplier'])
            ->whereNotNull('tanggal_kadaluarsa')
            ->where('tanggal_kadaluarsa', '>', now())
            ->where('tanggal_kadaluarsa', '<=', now()->addDays(90))
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->take(5)
            ->get();

        // Recent transactions
        $recentTransactions = Order::with('user')
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalRevenue', 'totalMedicines', 'totalSuppliers', 'totalCustomers', 'salesData', 'expiringMedicines', 'recentTransactions'));
    }
}
