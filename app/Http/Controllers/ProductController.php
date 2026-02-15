<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::query();
        
        // Filter by category (support multiple categories)
        if ($request->has('category')) {
            $categories = is_array($request->category) ? $request->category : [$request->category];
            $categories = array_filter($categories); // Remove empty values
            if (!empty($categories)) {
                $query->whereIn('category_id', $categories);
            }
        }
        
        // Filter by price range
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Filter by search
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%')
                  ->orWhere('composition', 'like', '%' . $request->search . '%');
            });
        }
        
        // Sort
        $sort = $request->get('sort', 'terbaru');
        switch ($sort) {
            case 'harga_rendah':
                $query->orderBy('price', 'asc');
                break;
            case 'harga_tinggi':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderByRaw('(SELECT AVG(rating) FROM order_items WHERE order_items.medicine_id = medicines.id) DESC');
                break;
            default:
                $query->orderByDesc('created_at');
        }
        
        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('medicines')->get();
        $selectedCategories = is_array($request->category) ? $request->category : ($request->category ? [$request->category] : []);
        
        return view('shop.products', compact('products', 'categories', 'selectedCategories'));
    }
}
