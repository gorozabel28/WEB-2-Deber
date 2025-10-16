<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Listar todos los productos (puede incluir categoría con eager loading)
    public function index()
    {
        $products = Product::with('category')->get(); // Trae productos con su categoría
        return response()->json($products, 200);
    }

    // Mostrar un producto específico
    public function show(Product $product)
    {
        return response()->json($product, 200);
    }

    // Crear un nuevo producto
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id', // Debe existir en categorías
        ]);

        $product = Product::create($request->all());
        return response()->json($product, 201);
    }

    // Actualizar un producto existente
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($request->all());
        return response()->json($product, 200);
    }

    // Eliminar un producto
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Producto eliminado'], 200);
    }
}
