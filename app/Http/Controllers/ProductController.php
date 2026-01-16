<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Muestra el detalle del producto y gestiona el origen inteligente
     */
    public function show(Product $product)
    {
        $previousUrl = url()->previous();
        $currentUrl = url()->current();

        // LÓGICA DE ORIGEN:
        // Solo guardamos la URL en la sesión si venimos de una página que NO es el detalle actual
        // y que no sea una acción del carrito, para asegurar que recordamos la TIENDA.
        if ($previousUrl !== $currentUrl && !str_contains($previousUrl, '/cart')) {
            session(['url_before_product' => $previousUrl]);
        }

        // Cargamos las relaciones necesarias para la vista
        $product->load(['store', 'images', 'category']);

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Guarda un producto nuevo
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images' => 'required|array|min:1',
            'images.*' => 'file|mimes:jpeg,png,jpg,webp,avif|max:10240' 
        ]);

        $store = Auth::user()->store;

        if (!$store) {
            return redirect()->back()->with('error', 'No tienes una tienda vinculada.');
        }

        // Creamos el producto base
        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'is_featured' => true,
        ]);

        // Procesamos las imágenes
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                // La primera imagen de la lista se asigna como la principal (portada)
                if ($index === 0) {
                    $product->update(['image' => $path]);
                } else {
                    // El resto van a la tabla de galería (ProductImage)
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $path
                    ]);
                }
            }
        }

        return redirect()->route('dashboard')->with('success', '¡Producto publicado con éxito!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images'); 
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Actualiza el producto (Corregido para el Frontend)
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'main_image' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif|max:10240',
            'images' => 'nullable|array',
            'images.*' => 'file|mimes:jpeg,png,jpg,webp,avif|max:10240'
        ]);

        // Actualizamos datos básicos
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;

        // Si cambió el nombre, actualizamos el slug
        if ($product->isDirty('name')) {
            $product->slug = Str::slug($request->name) . '-' . time();
        }

        // Manejo de la Imagen Principal (Portada)
        if ($request->hasFile('main_image')) {
            // Borramos la imagen anterior del disco si existe
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            // Guardamos la nueva
            $product->image = $request->file('main_image')->store('products', 'public');
        }

        $product->save();

        // Manejo de la Galería Adicional
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path
                ]);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Producto actualizado con éxito.');
    }

    /**
     * Elimina una imagen específica de la galería
     */
    public function destroyImage(ProductImage $image)
    {
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();

        return back()->with('success', 'Imagen eliminada correctamente.');
    }

    /**
     * Elimina el producto completo y sus archivos
     */
    public function destroy(Product $product)
    {
        // 1. Borrar imagen principal
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // 2. Borrar imágenes de la galería
        foreach ($product->images as $img) {
            if (Storage::disk('public')->exists($img->path)) {
                Storage::disk('public')->delete($img->path);
            }
        }

        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Producto eliminado por completo.');
    }
}