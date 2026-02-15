@extends('admin.layout')

@section('title', 'Detail Pelanggan')

@section('content')
<div class="content-header">
    <a href="{{ route('customers.index') }}" style="color: #10B981; text-decoration: none; margin-bottom: 10px; display: inline-block;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h1>{{ $user->name }}</h1>
    <p>Detail informasi dan riwayat pembelian pelanggan</p>
</div>

<!-- Customer Info -->
<div class="card">
    <div class="card-header">
        <h2>Informasi Pelanggan</h2>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Nama</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $user->name }}</p>
        </div>
        <div class="form-group">
            <label>Email</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $user->email }}</p>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Phone</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $user->phone ?? '-' }}</p>
        </div>
        <div class="form-group">
            <label>Terdaftar Sejak</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $user->created_at->format('d M Y H:i') }}</p>
        </div>
    </div>
    <div class="form-group">
        <label>Alamat</label>
        <p style="color: #1f2937; font-weight: 500;">{{ $user->address ?? '-' }}</p>
    </div>
</div>

<!-- Purchase History -->
<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2>Riwayat Pembelian</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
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
                        <td>{{ $order->items->count() }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($order->status == 'selesai')
                                <span class="badge badge-success">Selesai</span>
                            @elseif($order->status == 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @else
                                <span class="badge badge-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('sales-history.show', $order->id) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #9ca3af;">
                            Pelanggan belum memiliki riwayat pembelian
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
