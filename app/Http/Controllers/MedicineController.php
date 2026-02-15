<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Category;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::with('category', 'supplier')->paginate(10);
        return view('admin.medicines.index', compact('medicines'));
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = \App\Models\Supplier::all();
        return view('admin.medicines.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:medicines',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'composition' => 'nullable|string',
            'manufacturer' => 'nullable|string',
        ]);

        Medicine::create($validated);

        return redirect()->route('medicines.index')->with('success', 'Obat berhasil ditambahkan');
    }

    public function edit(Medicine $medicine)
    {
        $categories = Category::all();
        $suppliers = \App\Models\Supplier::all();
        return view('admin.medicines.edit', compact('medicine', 'categories', 'suppliers'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:medicines,code,' . $medicine->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'composition' => 'nullable|string',
            'manufacturer' => 'nullable|string',
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.index')->with('success', 'Obat berhasil diubah');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Obat berhasil dihapus');
    }

    public function stockDetail(Medicine $medicine)
    {
        $stockBatches = $medicine->pembelian()
            ->with('supplier')
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();
        
        return view('admin.medicines.stock-detail', compact('medicine', 'stockBatches'));
    }

    public function deleteStockBatch($batchId)
    {
        $pembelian = \App\Models\Pembelian::findOrFail($batchId);
        
        // Kurangi stok dari medicine
        $medicine = $pembelian->medicine;
        $medicine->decrement('stock', $pembelian->jumlah_stok);
        
        // Hapus batch
        $pembelian->delete();
        
        return redirect()->back()->with('success', 'Batch stok berhasil dihapus dan stok obat telah dikurangi');
    }
}
