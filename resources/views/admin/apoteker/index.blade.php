@extends('admin.layout')

@section('title', 'Akun Apoteker')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div class="content-header">
        <h1>Akun Apoteker</h1>
        <p>Kelola akun apoteker</p>
    </div>
    <a href="{{ route('apoteker.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Apoteker
    </a>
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
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Alamat</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($apotekers as $apoteker)
                    <tr>
                        <td>#{{ $apoteker->id }}</td>
                        <td><strong>{{ $apoteker->name }}</strong></td>
                        <td>{{ $apoteker->email }}</td>
                        <td>{{ $apoteker->phone ?? '-' }}</td>
                        <td>{{ Str::limit($apoteker->address ?? '-', 25) }}</td>
                        <td>{{ $apoteker->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('apoteker.show', $apoteker->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('apoteker.edit', $apoteker->id) }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('apoteker.destroy', $apoteker->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus akun apoteker ini?')">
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
                            Tidak ada data apoteker
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div style="margin-top: 20px; display: flex; justify-content: center;">
    {{ $apotekers->links() }}
</div>
@endsection
