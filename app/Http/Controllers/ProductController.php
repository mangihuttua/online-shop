<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // menampilkan Semua produk yang di input oleh admin
    public function listproducts()
    {
        //$products = Product::all();
        $products = Product::paginate(8);
        return view('index', compact('products'));
    }

        // menmapilkan detail produk berdasarkan id
    public function detailproduct($id)
    {
        $product = Product::find($id);
        return view('product.detail', compact('product'));
    }

     // masuk ke form add product
     public function create()
    {
        return view('admin.create');
    }

    // menyimpan data dari add product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|unique:products,sku',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_discounted' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image =$request->file('image');
            $imagepath = $image->store('product_images', 'public');
        }

        Product::create([
            'sku' => $validated['sku'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'price_discounted' => $validated['price_discounted'] ?? null,
            'image_path' => $imagepath ?? null,
        ]);

        return redirect()->route('home');
    }

        // masuk ke form edit product
     public function edit( $id)
    {   
        $product = Product::find($id);
        return view("admin.edit", compact("product"));
    }

    // menyimpan data dari edit product
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        
        $validated = $request->validate([
            'sku' => 'required|string|unique:products,sku,' . $id,
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_discounted' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagepath = $product->image_path;
        if ($request->hasFile('image')) {
            $imagepath = $request->file('image')->store('product_images', 'public');
        }

        $product->update([
            'sku' => $validated['sku'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'price_discounted' => $validated['price_discounted'] ?? null,
            'image_path' => $imagepath,
        ]);
        
        return redirect()->route('home')->with('success', 'Product updated successfully!');
    }

    // menghapus produk berdasarkan id
    public function delete($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('home');
    }

}