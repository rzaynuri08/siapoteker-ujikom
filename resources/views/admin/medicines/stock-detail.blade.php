@extends('admin.layout')

@section('title', 'Detail Stok Obat')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div class="content-header">
        <a href="{{ route('medicines.index') }}" style="color: #10B981; text-decoration: none; margin-bottom: 10px; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1>Detail Stok: {{ $medicine->name }}</h1>
        <p>Daftar batch stok dengan tanggal kadaluarsa berbeda</p>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
        <h3 style="margin: 0 0 10px 0; font-size: 18px;">Informasi Obat</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
                <div style="opacity: 0.9; font-size: 13px;">Kode</div>
                <div style="font-weight: 600; font-size: 16px;">{{ $medicine->code }}</div>
            </div>
            <div>
                <div style="opacity: 0.9; font-size: 13px;">Kategori</div>
                <div style="font-weight: 600; font-size: 16px;">{{ $medicine->category->name }}</div>
            </div>
            <div>
                <div style="opacity: 0.9; font-size: 13px;">Harga Jual</div>
                <div style="font-weight: 600; font-size: 16px;">Rp {{ number_format($medicine->price, 0, ',', '.') }}</div>
            </div>
            <div>
                <div style="opacity: 0.9; font-size: 13px;">Total Stok</div>
                <div style="font-weight: 600; font-size: 16px;">{{ $medicine->stock }} unit</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div style="padding: 20px; border-bottom: 1px solid #e5e7eb;">
        <h3 style="margin: 0; font-size: 18px; color: #1f2937;">
            <i class="fas fa-boxes" style="color: #10B981;"></i> Batch Stok
        </h3>
        <p style="margin: 5px 0 0 0; color: #6b7280; font-size: 14px;">
            Total {{ $stockBatches->count() }} batch stok terdaftar
        </p>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Batch ID</th>
                    <th>Supplier</th>
                    <th>Jumlah Stok</th>
                    <th>Harga Beli</th>
                    <th>Tanggal Pembelian</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockBatches as $batch)
                    <tr style="{{ $batch->isExpired() ? 'background-color: #fee2e2;' : '' }}">
                        <td><strong>#{{ $batch->id }}</strong></td>
                        <td>{{ $batch->supplier->name }}</td>
                        <td>
                            <span class="badge" style="background: #10B981; color: white; padding: 5px 10px; border-radius: 6px; font-weight: 600;">
                                {{ $batch->jumlah_stok }} unit
                            </span>
                        </td>
                        <td>Rp {{ number_format($batch->harga_beli, 0, ',', '.') }}</td>
                        <td>{{ $batch->tanggal_pembelian->format('d M Y') }}</td>
                        <td>
                            @if($batch->tanggal_kadaluarsa)
                                {{ $batch->tanggal_kadaluarsa->format('d M Y') }}
                                @php
                                    $daysUntilExpiry = now()->diffInDays($batch->tanggal_kadaluarsa, false);
                                @endphp
                                @if($daysUntilExpiry < 0)
                                    <br><small style="color: #dc2626; font-weight: 600;">(Kadaluarsa)</small>
                                @elseif($daysUntilExpiry <= 30)
                                    <br><small style="color: #f59e0b; font-weight: 600;">({{ ceil($daysUntilExpiry) }} hari lagi)</small>
                                @endif
                            @else
                                <span style="color: #6b7280;">-</span>
                            @endif
                        </td>
                        <td>
                            @if($batch->isExpired())
                                <span class="badge badge-danger">Kadaluarsa</span>
                            @elseif($batch->tanggal_kadaluarsa && now()->diffInDays($batch->tanggal_kadaluarsa, false) <= 30)
                                <span class="badge" style="background: #f59e0b; color: white;">Hampir Kadaluarsa</span>
                            @else
                                <span class="badge" style="background: #10B981; color: white;">Baik</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('pembelian.edit', $batch->id) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('medicines.delete-batch', $batch->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus batch ini? Stok akan berkurang sebanyak {{ $batch->jumlah_stok }} unit.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Batch">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: #9ca3af;">
                            Belum ada data batch stok untuk obat ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($stockBatches->filter(fn($b) => $b->isExpired())->count() > 0)
<div style="margin-top: 20px; padding: 15px; background: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px;">
    <div style="display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-triangle" style="color: #dc2626; font-size: 20px;"></i>
        <div>
            <strong style="color: #991b1b;">Peringatan:</strong>
            <span style="color: #7f1d1d;">Terdapat {{ $stockBatches->filter(fn($b) => $b->isExpired())->count() }} batch yang sudah kadaluarsa. Segera hapus untuk mengurangi stok.</span>
        </div>
    </div>
</div>
@endif

@endsection
