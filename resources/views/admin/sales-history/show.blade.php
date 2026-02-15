@extends('admin.layout')

@section('title', 'Detail Transaksi')

@section('content')
@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ef4444;">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

<div class="content-header">
    <a href="{{ route('sales-history.index') }}" style="color: #10B981; text-decoration: none; margin-bottom: 10px; display: inline-block;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>{{ $order->transaction_id }}</h1>
            <p>Detail transaksi dan informasi pesanan</p>
        </div>
        @if($order->status == 'pending')
        <div style="display: flex; gap: 10px;">
            <form action="{{ route('sales-history.decline', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menolak pesanan ini?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn" style="background: #ef4444; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-times-circle"></i> Tolak Pesanan
                </button>
            </form>
            <form action="{{ route('sales-history.accept', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menerima pesanan ini?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn" style="background: #10B981; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-check-circle"></i> Terima Pesanan
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Order Info -->
    <div class="card">
        <div class="card-header">
            <h2>Informasi Pesanan</h2>
        </div>
        <div class="form-group">
            <label>ID Transaksi</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $order->transaction_id }}</p>
        </div>
        <div class="form-group">
            <label>Status</label>
            <p style="color: #1f2937; font-weight: 500;">
                @if($order->status == 'selesai')
                    <span class="badge badge-success">Selesai</span>
                @elseif($order->status == 'dalam pengantaran')
                    <span class="badge badge-info" style="background: #3b82f6;">Dalam Pengantaran</span>
                @elseif($order->status == 'pending')
                    <span class="badge badge-warning">Pending</span>
                @else
                    <span class="badge badge-danger">Dibatalkan</span>
                @endif
            </p>
        </div>
        <div class="form-group">
            <label>Tanggal Pesanan</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $order->created_at->format('d M Y H:i') }}</p>
        </div>
        <div class="form-group">
            <label>Total Pesanan</label>
            <p style="color: #10B981; font-weight: 700; font-size: 18px;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Customer Info -->
    <div class="card">
        <div class="card-header">
            <h2>Informasi Pelanggan</h2>
        </div>
        <div class="form-group">
            <label>Nama</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $order->user->name }}</p>
        </div>
        <div class="form-group">
            <label>Email</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $order->user->email }}</p>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $order->user->phone ?? '-' }}</p>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <p style="color: #1f2937; font-weight: 500;">{{ $order->user->address ?? '-' }}</p>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="card">
    <div class="card-header">
        <h2>Detail Pesanan</h2>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Obat</th>
                    <th>Kode</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->medicine->name }}</strong></td>
                        <td>{{ $item->medicine->code }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr style="background: #f9fafb; font-weight: 700;">
                    <td colspan="4" style="text-align: right; padding: 15px;">TOTAL</td>
                    <td style="padding: 15px; color: #10B981;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
