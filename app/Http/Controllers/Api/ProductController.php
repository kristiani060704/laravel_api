<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /products - Menampilkan semua produk
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    // GET /products/{id} - Menampilkan detail produk
    public function show($id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }
        
        return response()->json($product);
    }

    // POST /products - Menambah produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|integer',
            'foto' => 'nullable|string'
        ]);

        $product = Product::create($request->all());
        
        return response()->json($product, 201);
    }

    // PUT /products/{id} - Mengupdate produk
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $request->validate([
            'nama' => 'string|max:255',
            'deskripsi' => 'string',
            'harga' => 'integer',
            'foto' => 'nullable|string'
            
        ]);

        $product->update($request->all());
        
        return response()->json($product);
    }

    // DELETE /products/{id} - Menghapus produk
    public function destroy($id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $product->delete();
        
        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}