@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="content-header">
    <h1>Dashboard</h1>
    <p>Selamat datang di panel administrasi</p>
</div>

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <!-- Total Penjualan -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #6b7280; font-size: 13px; margin-bottom: 5px;">Total Penjualan</p>
                <h2 style="color: #10B981; font-size: 28px; font-weight: 700;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
            </div>
            <div style="background: #dbeafe; padding: 15px; border-radius: 12px; color: #3B82F6; font-size: 28px;">
                <i class="fas fa-chart-bar"></i>
            </div>
        </div>
    </div>

    <!-- Total Obat -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #6b7280; font-size: 13px; margin-bottom: 5px;">Total Obat</p>
                <h2 style="color: #10B981; font-size: 28px; font-weight: 700;">{{ $totalMedicines }}</h2>
            </div>
            <div style="background: #d1fae5; padding: 15px; border-radius: 12px; color: #10B981; font-size: 28px;">
                <i class="fas fa-pills"></i>
            </div>
        </div>
    </div>

    <!-- Total Supplier -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #6b7280; font-size: 13px; margin-bottom: 5px;">Total Supplier</p>
                <h2 style="color: #10B981; font-size: 28px; font-weight: 700;">{{ $totalSuppliers }}</h2>
            </div>
            <div style="background: #fce7f3; padding: 15px; border-radius: 12px; color: #ec4899; font-size: 28px;">
                <i class="fas fa-truck"></i>
            </div>
        </div>
    </div>

    <!-- Total Pelanggan -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #6b7280; font-size: 13px; margin-bottom: 5px;">Total Pelanggan</p>
                <h2 style="color: #10B981; font-size: 28px; font-weight: 700;">{{ $totalCustomers }}</h2>
            </div>
            <div style="background: #fed7aa; padding: 15px; border-radius: 12px; color: #f97316; font-size: 28px;">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Grafik Penjualan -->
    <div class="card">
        <div class="card-header">
            <div>
                <h2>Grafik Penjualan</h2>
            </div>
            <div style="display: flex; gap: 10px;">
                <button style="background: #10B981; color: white; padding: 8px 15px; border: none; border-radius: 6px; font-size: 12px; cursor: pointer;">7 Hari</button>
                <button style="background: #e5e7eb; color: #6b7280; padding: 8px 15px; border: none; border-radius: 6px; font-size: 12px; cursor: pointer;">30 Hari</button>
                <button style="background: #e5e7eb; color: #6b7280; padding: 8px 15px; border: none; border-radius: 6px; font-size: 12px; cursor: pointer;">90 Hari</button>
            </div>
        </div>
        <canvas id="salesChart" style="max-height: 300px;"></canvas>
    </div>

    <!-- Obat Hampir Kadaluarsa -->
    <div class="card">
        <div class="card-header">
            <h2>Obat Hampir Kadaluarsa</h2>
        </div>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            @forelse($expiringMedicines as $batch)
                @php
                    $daysUntilExpiry = now()->diffInDays($batch->tanggal_kadaluarsa, false);
                    $statusColor = $daysUntilExpiry <= 30 ? '#dc2626' : ($daysUntilExpiry <= 60 ? '#f59e0b' : '#3B82F6');
                @endphp
                <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #e5e7eb;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="background: {{ $daysUntilExpiry <= 30 ? '#fee2e2' : ($daysUntilExpiry <= 60 ? '#fef3c7' : '#dbeafe') }}; color: {{ $statusColor }}; padding: 10px; border-radius: 8px; font-size: 14px; font-weight: 700; text-align: center; min-width: 50px;">
                            {{ ceil($daysUntilExpiry) }}d
                        </div>
                        <div>
                            <p style="font-weight: 600; color: #1f2937;">{{ $batch->medicine->name }}</p>
                            <p style="font-size: 12px; color: #9ca3af;">Batch #{{ $batch->id }} • {{ $batch->jumlah_stok }} unit • {{ $batch->tanggal_kadaluarsa->format('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('medicines.stock-detail', $batch->medicine_id) }}" style="background: #e5e7eb; color: #6b7280; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
                        Detail
                    </a>
                </div>
            @empty
                <div style="text-align: center; padding: 30px; color: #9ca3af;">
                    <i class="fas fa-check-circle" style="font-size: 32px; margin-bottom: 10px; color: #10B981;"></i>
                    <p>Tidak ada obat yang hampir kadaluarsa</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Transaksi Terbaru -->
<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2>Transaksi Terbaru</h2>
        <a href="{{ route('sales-history.index') }}" style="color: #10B981; text-decoration: none; font-size: 13px;">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Obat</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTransactions as $transaction)
                    <tr>
                        <td><a href="{{ route('sales-history.show', $transaction->id) }}" style="color: #3B82F6; text-decoration: none;">{{ $transaction->transaction_id }}</a></td>
                        <td>{{ $transaction->user->name }}</td>
                        <td>
                            @foreach($transaction->items as $item)
                                <span>{{ $item->medicine->name }}</span>
                                @if(!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>{{ $transaction->items->sum('quantity') }}</td>
                        <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($transaction->status == 'selesai')
                                <span class="badge badge-success">Selesai</span>
                            @elseif($transaction->status == 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @else
                                <span class="badge badge-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td>{{ $transaction->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($salesData);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: Object.keys(salesData),
            datasets: [{
                label: 'Penjualan',
                data: Object.values(salesData),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: '#10B981'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
