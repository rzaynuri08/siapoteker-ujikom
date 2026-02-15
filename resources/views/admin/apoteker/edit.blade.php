@extends('admin.layout')

@section('title', 'Edit Apoteker')

@section('content')
<div class="content-header">
    <h1>Edit Apoteker</h1>
    <p>Ubah data apoteker</p>
</div>

<div class="card">
    <form action="{{ route('apoteker.update', $apoteker) }}" method="POST" style="width: 100%;">
        @csrf
        @method('PUT')
        
        <div class="form-row">
            <div class="form-group">
                <label for="name">Nama Lengkap <span style="color: #ef4444;">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $apoteker->name) }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color: #ef4444;">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $apoteker->email) }}" required>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password">
                <small style="color: #6b7280; font-size: 12px;">Kosongkan jika tidak ingin mengubah password</small>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $apoteker->phone) }}" placeholder="Opsional">
                @error('phone')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="address">Alamat</label>
            <textarea id="address" name="address" rows="3" placeholder="Opsional">{{ old('address', $apoteker->address) }}</textarea>
            @error('address')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('apoteker.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
