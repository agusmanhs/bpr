<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('order')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'category'    => 'required|in:tabungan,deposito,kredit',
            'description' => 'nullable|string',
            'features'    => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
            'color'       => 'nullable|string|max:20',
            'is_active'   => 'boolean',
            'order'       => 'integer',
        ]);
        $data['features'] = $request->features
            ? array_values(array_filter(array_map('trim', explode("\n", $request->features))))
            : null;
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'category'    => 'required|in:tabungan,deposito,kredit',
            'description' => 'nullable|string',
            'features'    => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
            'color'       => 'nullable|string|max:20',
            'is_active'   => 'boolean',
            'order'       => 'integer',
        ]);
        $data['features'] = $request->features
            ? array_values(array_filter(array_map('trim', explode("\n", $request->features))))
            : null;
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
