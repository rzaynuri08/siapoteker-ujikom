<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = Pembelian::with('medicine', 'supplier')
            ->latest('tanggal_pembelian')
            ->paginate(15);
        return view('admin.pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $medicines = Medicine::with('supplier')->get();
        $suppliers = Supplier::all();
        return view('admin.pembelian.create', compact('medicines', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah_stok' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_pembelian' => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after:tanggal_pembelian',
            'catatan' => 'nullable|string',
        ]);

        // Tambah stok ke medicine
        $medicine = Medicine::find($validated['medicine_id']);
        $medicine->increment('stock', $validated['jumlah_stok']);

        // Simpan pembelian
        Pembelian::create($validated);

        return redirect()->route('pembelian.index')->with('success', 'Stok berhasil ditambahkan');
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load('medicine', 'supplier');
        return view('admin.pembelian.show', compact('pembelian'));
    }

    public function edit(Pembelian $pembelian)
    {
        $medicines = Medicine::with('supplier')->get();
        $suppliers = Supplier::all();
        return view('admin.pembelian.edit', compact('pembelian', 'medicines', 'suppliers'));
    }

    public function update(Request $request, Pembelian $pembelian)
    {
        $validated = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'jumlah_stok' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_pembelian' => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after:tanggal_pembelian',
            'catatan' => 'nullable|string',
        ]);

        // Jika medicine berubah, kembalikan stok lama dan tambah stok baru
        if ($pembelian->medicine_id != $validated['medicine_id']) {
            $oldMedicine = Medicine::find($pembelian->medicine_id);
            $oldMedicine->decrement('stock', $pembelian->jumlah_stok);
            
            $newMedicine = Medicine::find($validated['medicine_id']);
            $newMedicine->increment('stock', $validated['jumlah_stok']);
        } elseif ($pembelian->jumlah_stok != $validated['jumlah_stok']) {
            // Jika hanya jumlah stok berubah
            $selisih = $validated['jumlah_stok'] - $pembelian->jumlah_stok;
            $medicine = Medicine::find($pembelian->medicine_id);
            if ($selisih > 0) {
                $medicine->increment('stock', $selisih);
            } else {
                $medicine->decrement('stock', abs($selisih));
            }
        }

        $pembelian->update($validated);

        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil diubah');
    }

    public function destroy(Pembelian $pembelian)
    {
        // Kembalikan stok ke medicine
        $medicine = Medicine::find($pembelian->medicine_id);
        $medicine->decrement('stock', $pembelian->jumlah_stok);

        $pembelian->delete();

        return redirect()->route('pembelian.index')->with('success', 'Data pembelian berhasil dihapus');
    }
}
