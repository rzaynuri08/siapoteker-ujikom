@extends('admin.layout')

@section('title', 'Edit Diskon')

@section('content')
<div class="content-header">
    <h1>Edit Diskon</h1>
    <p>Ubah data diskon {{ $discount->name }}</p>
</div>

<div class="card" style="width: 100%;">
    <form action="{{ route('discounts.update', $discount->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Diskon *</label>
            <input type="text" name="name" value="{{ old('name', $discount->name) }}" required>
            @error('name')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kode Diskon *</label>
                <input type="text" name="code" value="{{ old('code', $discount->code) }}" required>
                @error('code')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Persentase Diskon % *</label>
                <input type="number" name="discount_percent" value="{{ old('discount_percent', $discount->discount_percent) }}" min="0" max="100" required>
                @error('discount_percent')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description">{{ old('description', $discount->description) }}</textarea>
            @error('description')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Max Potongan (Rp)</label>
                <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount', $discount->max_discount_amount) }}" step="0.01">
                @error('max_discount_amount')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Maksimal Penggunaan</label>
                <input type="number" name="max_usage" value="{{ old('max_usage', $discount->max_usage) }}" min="1">
                @error('max_usage')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Mulai *</label>
                <input type="date" name="start_date" value="{{ old('start_date', $discount->start_date->format('Y-m-d')) }}" required>
                @error('start_date')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Tanggal Berakhir *</label>
                <input type="date" name="end_date" value="{{ old('end_date', $discount->end_date->format('Y-m-d')) }}" required>
                @error('end_date')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $discount->is_active) ? 'checked' : '' }}>
                Aktif
            </label>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('discounts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
