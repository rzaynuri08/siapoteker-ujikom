@extends('admin.layout')

@section('title', 'Edit Obat')

@section('content')
<div class="content-header">
    <h1>Edit Obat</h1>
    <p>Ubah data obat {{ $medicine->name }}</p>
</div>

<div class="card" style="width: 100%;">
    <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Obat *</label>
            <input type="text" name="name" value="{{ old('name', $medicine->name) }}" required>
            @error('name')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kode Obat *</label>
                <input type="text" name="code" value="{{ old('code', $medicine->code) }}" required>
                @error('code')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $medicine->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Supplier</label>
                <select name="supplier_id">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $medicine->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
                @error('supplier_id')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description">{{ old('description', $medicine->description) }}</textarea>
            @error('description')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Harga *</label>
                <input type="number" name="price" value="{{ old('price', $medicine->price) }}" step="0.01" required>
                @error('price')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $medicine->stock) }}" required>
                @error('stock')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Minimum Stok *</label>
                <input type="number" name="min_stock" value="{{ old('min_stock', $medicine->min_stock) }}" required>
                @error('min_stock')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Komposisi</label>
                <input type="text" name="composition" value="{{ old('composition', $medicine->composition) }}">
                @error('composition')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>Manufaktur</label>
            <input type="text" name="manufacturer" value="{{ old('manufacturer', $medicine->manufacturer) }}">
            @error('manufacturer')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('medicines.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
