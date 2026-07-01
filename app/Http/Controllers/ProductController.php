<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::with('category');

    if ($request->search) {
        $query->where('nama_produk', 'like', '%' . $request->search . '%');
    }

    $products = $query->latest()
        ->paginate(5)
        ->withQueryString();

    return view('products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
{
    
    $request->validate([
        'category_id' => 'required',
        'nama_produk' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar' => 'required|image|mimes:jpg,jpeg,png,webp'
    ]);

    $data = $request->all();

    if ($request->file('gambar')) {

    $file = $request->file('gambar');

    $filename = time() . '.' . $file->getClientOriginalExtension();

    // 🔥 pakai path langsung biar aman
    $file->move(public_path('uploads'), $filename);

    $data['gambar'] = $filename;
}
    Product::create($data);

    return redirect()->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan');
}

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required',
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['gambar'] = $filename;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->back()
            ->with('success', 'Produk berhasil dihapus');
    }
}