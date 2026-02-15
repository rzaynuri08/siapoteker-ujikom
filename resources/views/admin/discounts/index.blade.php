@extends('admin.layout')

@section('title', 'Data Diskon')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div class="content-header">
        <h1>Data Diskon</h1>
        <p>Kelola data diskon</p>
    </div>
    <a href="{{ route('discounts.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Diskon
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Diskon</th>
                    <th>Kode</th>
                    <th>Potongan</th>
                    <th>Tanggal Berlaku</th>
                    <th>Penggunaan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($discounts as $discount)
                    <tr>
                        <td><strong>{{ $discount->name }}</strong></td>
                        <td><code>{{ $discount->code }}</code></td>
                        <td>{{ $discount->discount_percent }}%</td>
                        <td>{{ $discount->start_date->format('d M Y') }} - {{ $discount->end_date->format('d M Y') }}</td>
                        <td>{{ $discount->usage_count }}{{ $discount->max_usage ? '/' . $discount->max_usage : '' }}</td>
                        <td>
                            @if($discount->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('discounts.edit', $discount->id) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('discounts.destroy', $discount->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            Tidak ada data diskon
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div style="margin-top: 20px; display: flex; justify-content: center;">
    {{ $discounts->links() }}
</div>
@endsection
