@extends('admin.layout')

@section('title', 'Edit Supplier')

@section('content')
<div class="content-header">
    <h1>Edit Supplier</h1>
    <p>Ubah data supplier {{ $supplier->name }}</p>
</div>

<div class="card" style="width: 100%;">
    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Supplier *</label>
            <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required>
            @error('name')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Alamat *</label>
            <textarea name="address" required>{{ old('address', $supplier->address) }}</textarea>
            @error('address')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" required>
                @error('email')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>Phone *</label>
                <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" required>
                @error('phone')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kontak Person</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}">
                @error('contact_person')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label>No. Rekening Bank</label>
                <input type="text" name="bank_account" value="{{ old('bank_account', $supplier->bank_account) }}">
                @error('bank_account')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="notes">{{ old('notes', $supplier->notes) }}</textarea>
            @error('notes')<span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $supplier->is_active) ? 'checked' : '' }}>
                Aktif
            </label>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
