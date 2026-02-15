<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::paginate(10);
        return view('admin.discounts.index', compact('discounts'));
    }

    public function create()
    {
        return view('admin.discounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:discounts',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:discounts',
            'discount_percent' => 'required|integer|min:0|max:100',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'max_usage' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        Discount::create($validated);

        return redirect()->route('discounts.index')->with('success', 'Diskon berhasil ditambahkan');
    }

    public function edit(Discount $discount)
    {
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:discounts,name,' . $discount->id,
            'description' => 'nullable|string',
            'code' => 'required|string|unique:discounts,code,' . $discount->id,
            'discount_percent' => 'required|integer|min:0|max:100',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'max_usage' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        $discount->update($validated);

        return redirect()->route('discounts.index')->with('success', 'Diskon berhasil diubah');
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();
        return redirect()->route('discounts.index')->with('success', 'Diskon berhasil dihapus');
    }
}
