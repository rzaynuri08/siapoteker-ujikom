@extends('admin.layout')

@section('title', 'Edit Pembelian')

@section('content')
<div class="content-header">
    <a href="{{ route('pembelian.index') }}" style="color: #10B981; text-decoration: none; margin-bottom: 10px; display: inline-block;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h1>Edit Data Pembelian</h1>
    <p>Ubah data pembelian stok obat</p>
</div>

<div style="width: 100%;">
    <div class="card">
        <div class="card-header">
            <h2>Form Edit Pembelian</h2>
        </div>
        
        <form action="{{ route('pembelian.update', $pembelian) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Obat <span style="color: #ef4444;">*</span></label>
                <select name="medicine_id" class="form-control" required onchange="updateSupplier()">
                    <option value="">-- Pilih Obat --</option>
                    @foreach($medicines as $medicine)
                        <option value="{{ $medicine->id }}" data-supplier="{{ $medicine->supplier_id }}" 
                            @if($pembelian->medicine_id == $medicine->id) selected @endif>
                            {{ $medicine->name }} (Stok: {{ $medicine->stock }})
                        </option>
                    @endforeach
                </select>
                @error('medicine_id')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Supplier <span style="color: #ef4444;">*</span></label>
                <select name="supplier_id" class="form-control" id="supplier_id" required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @if($pembelian->supplier_id == $supplier->id) selected @endif>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
                @error('supplier_id')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Stok <span style="color: #ef4444;">*</span></label>
                <input type="number" name="jumlah_stok" class="form-control" min="1" value="{{ $pembelian->jumlah_stok }}" required>
                @error('jumlah_stok')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Beli per Unit (Rp) <span style="color: #ef4444;">*</span></label>
                <input type="number" name="harga_beli" class="form-control" min="0" step="0.01" value="{{ $pembelian->harga_beli }}" required>
                @error('harga_beli')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Pembelian <span style="color: #ef4444;">*</span></label>
                <input type="date" name="tanggal_pembelian" class="form-control" value="{{ $pembelian->tanggal_pembelian->format('Y-m-d') }}" required>
                @error('tanggal_pembelian')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" class="form-control" value="{{ $pembelian->tanggal_kadaluarsa ? $pembelian->tanggal_kadaluarsa->format('Y-m-d') : '' }}">
                <small style="color: #6b7280; font-size: 12px;">Opsional - Kosongkan jika tidak ada tanggal kadaluarsa</small>
                @error('tanggal_kadaluarsa')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control" rows="4" placeholder="Catatan tambahan...">{{ $pembelian->catatan }}</textarea>
                @error('catatan')
                    <span style="color: #ef4444; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="background: #10B981; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary" style="background: #6b7280; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function updateSupplier() {
    const medicineSelect = document.querySelector('select[name="medicine_id"]');
    const supplierId = medicineSelect.options[medicineSelect.selectedIndex].dataset.supplier;
    const supplierSelect = document.getElementById('supplier_id');
    
    if (supplierId) {
        supplierSelect.value = supplierId;
    }
}
</script>
@endsection
