@extends('admin.layout')

@section('title', 'Kelola Stok')

@section('content')
<div class="content-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Kelola Stok Obat</h1>
            <p>Tambah dan kelola history pembelian stok obat</p>
        </div>
        <a href="{{ route('pembelian.create') }}" class="btn btn-primary" style="background: #10B981;">
            <i class="fas fa-plus"></i> Tambah Stok
        </a>
    </div>
</div>

@if(session('success'))
<div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Obat</th>
                    <th>Supplier</th>
                    <th>Jumlah Stok</th>
                    <th>Harga Beli (Rp)</th>
                    <th>Tanggal Pembelian</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Total (Rp)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembelian as $item)
                    <tr style="{{ $item->isExpired() ? 'background-color: #fee2e2;' : '' }}">
                        <td><strong>{{ $item->medicine->name }}</strong></td>
                        <td>{{ $item->supplier->name ?? '-' }}</td>
                        <td>
                            <span style="background: #f0fdf4; color: #10B981; padding: 4px 8px; border-radius: 4px; font-weight: 600;">
                                {{ $item->jumlah_stok }} unit
                            </span>
                        </td>
                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td>{{ $item->tanggal_pembelian->format('d M Y') }}</td>
                        <td>
                            @if($item->tanggal_kadaluarsa)
                                {{ $item->tanggal_kadaluarsa->format('d M Y') }}
                                @if($item->isExpired())
                                    <br><span class="badge badge-danger" style="font-size: 11px;">Kadaluarsa</span>
                                @elseif(now()->diffInDays($item->tanggal_kadaluarsa, false) <= 30)
                                    <br><span class="badge" style="background: #f59e0b; color: white; font-size: 11px;">{{ ceil(now()->diffInDays($item->tanggal_kadaluarsa, false)) }} hari lagi</span>
                                @endif
                            @else
                                <span style="color: #9ca3af;">-</span>
                            @endif
                        </td>
                        <td><strong>Rp {{ number_format($item->jumlah_stok * $item->harga_beli, 0, ',', '.') }}</strong></td>
                        <td>
                            <a href="{{ route('pembelian.edit', $item) }}" class="btn btn-secondary btn-sm" style="background: #3b82f6; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 12px;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            @if(Auth::user()->role === 'admin')
                            <form action="{{ route('pembelian.destroy', $item) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-secondary btn-sm" style="background: #ef4444; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 12px;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">
                            Tidak ada data pembelian
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div style="margin-top: 20px; display: flex; justify-content: center;">
    {{ $pembelian->links() }}
</div>
@endsection
