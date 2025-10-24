<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    public function index(Request $request)
{
    $query = Promotion::query();
    
    //function untuk filter product berdasarkan size pot
    if ($request->filled('pot')) {
        $query->where('pot', $request->pot);
    }
    
    //function untuk filter product sesuai dengan kategorinya
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }
    
    //function untuk filter product berdasarkan range harga
    if ($request->filled('price_range')) {
        $priceRange = explode('-', $request->price_range);
        
        if (count($priceRange) === 2) {
            $min = (int)$priceRange[0];
            $max = (int)$priceRange[1];
            
            //validasi tambahan
            if ($min >= 0 && $max > $min) {
                $query->whereBetween('price', [$min, $max]);
            }
        }
    }

    $promotions = $query->get();
    
    return view('promotions.index', compact('promotions'));
}

    public function create()
    {
        return view('promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'rim_size' => 'required',
            'material' => 'required',
            'type' => 'required',
            'pot' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promotions', 'public');
        }

        Promotion::create($validated);

        return redirect()->route('promotions.index')->with('success', 'Promotion created successfully.');
    }

    public function show(Promotion $promotion)
    {
        return view('promotions.show', compact('promotion'));
    }

    public function edit(Promotion $promotion)
    {
        return view('promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
{
    $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'price' => 'required|numeric|min:0',
        'category' => 'required',
        'rim_size' => 'required',
        'material' => 'required',
        'type' => 'required',
        'pot' => 'required|integer|min:1',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        if ($promotion->image) {
            Storage::delete('public/'.$promotion->image);
        }
        $validated['image'] = $request->file('image')->store('promotions', 'public');
    }

    try {
        $promotion->update($validated);
        return redirect()->route('promotions.show', $promotion)
                       ->with('success', 'Produk berhasil diperbarui!');
    } catch (\Exception $e) {
        logger()->error('Update Error:', ['error' => $e->getMessage()]);
        return back()->with('error', 'Gagal memperbarui produk: '.$e->getMessage());
    }
}
    public function destroy(Promotion $promotion)
    {
        if ($promotion->image) {
            Storage::delete('public/'.$promotion->image);
        }
        $promotion->delete();
        return redirect()->route('promotions.index')->with('success', 'Promotion deleted successfully.');
    }
}
