@extends('admin.layout')

@section('title', 'Data Obat')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div class="content-header">
        <h1>Data Obat</h1>
        <p>Kelola data obat</p>
    </div>
    <a href="{{ route('medicines.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Obat
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Min Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicines as $medicine)
                    <tr>
                        <td><strong>{{ $medicine->code }}</strong></td>
                        <td>{{ $medicine->name }}</td>
                        <td>{{ $medicine->category->name }}</td>
                        <td>Rp {{ number_format($medicine->price, 0, ',', '.') }}</td>
                        <td>
                            {{ $medicine->stock }}
                            @if($medicine->stock <= $medicine->min_stock)
                                <span class="badge badge-danger" style="margin-left: 8px;">Stok Rendah</span>
                            @endif
                        </td>
                        <td>{{ $medicine->min_stock }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('medicines.stock-detail', $medicine->id) }}" class="btn btn-info btn-sm" title="Detail Stok">
                                    <i class="fas fa-box"></i>
                                </a>
                                <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('medicines.destroy', $medicine->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #9ca3af;">
                            Tidak ada data obat
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div style="margin-top: 20px; display: flex; justify-content: center;">
    {{ $medicines->links() }}
</div>
@endsection
