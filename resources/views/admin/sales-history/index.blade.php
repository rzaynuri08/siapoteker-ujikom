@extends('admin.layout')

@section('title', 'Riwayat Penjualan')

@section('content')
<div class="content-header">
    <h1>Riwayat Penjualan</h1>
    <p>Lihat seluruh riwayat transaksi penjualan</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->transaction_id }}</strong></td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->items->count() }} item</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($order->status == 'selesai')
                                <span class="badge badge-success">Selesai</span>
                            @elseif($order->status == 'dalam pengantaran')
                                <span class="badge badge-info" style="background: #3b82f6;">Dalam Pengantaran</span>
                            @elseif($order->status == 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @else
                                <span class="badge badge-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('sales-history.show', $order->id) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">
                            Tidak ada riwayat penjualan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div style="margin-top: 20px; display: flex; justify-content: center;">
    {{ $orders->links() }}
</div>
@endsection
