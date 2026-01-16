<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Category;
use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // <--- Importante para manejar archivos

class StoreController extends Controller
{
    /**
     * Muestra la página principal del Marketplace (Pública).
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        
        $stores = Store::with('products.reviews')->where('is_active', true)->get();

        $search = $request->input('search');
        $categoryId = $request->input('category');

        $query = Product::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->with(['images', 'category', 'store.products.reviews'])
                          ->latest()
                          ->get();

        // --- LÓGICA DE PRODUCTOS DESTACADOS PARA EL BANNER (CORREGIDA) ---
        // Buscamos los 10 productos más vendidos basándonos en la relación order_items
        $topProducts = Product::withCount('order_items')
            ->orderByDesc('order_items_count')
            ->take(10)
            ->get();

        // Seleccionamos 5 al azar para el carrusel
        $featuredProducts = $topProducts->count() > 0 
            ? $topProducts->random(min($topProducts->count(), 5)) 
            : collect();

        return view('welcome', compact('stores', 'categories', 'products', 'featuredProducts'));
    }

    /**
     * Muestra el perfil público de la tienda con sus productos (Micrositio).
     * NUEVO MÉTODO PARA EL PASO 1
     */
    public function profile($slug)
    {
        // Buscamos la tienda por slug con sus productos y las reseñas de esos productos
        $store = Store::with(['products.images', 'products.reviews.user'])
                      ->where('slug', $slug)
                      ->where('is_active', true)
                      ->firstOrFail();

        // Calculamos la reputación general de la tienda
        // flatMap une todas las reseñas de todos los productos de esta tienda en una sola colección
        $allReviews = $store->products->flatMap->reviews;
        
        $averageRating = $allReviews->avg('rating') ?? 0;
        $totalReviews = $allReviews->count();

        return view('stores.profile', compact('store', 'averageRating', 'totalReviews'));
    }

    /**
     * Muestra el formulario para crear la tienda (Protegida).
     */
    public function create()
    {
        if (Auth::user()->store) {
            return redirect()->route('dashboard');
        }

        return view('stores.create');
    }

    /**
     * Guarda la nueva tienda en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:stores',
            'phone' => 'nullable|string|max:20',
            'tax_id' => 'nullable|string|max:255', // Campo para RIF
            'description' => 'nullable|string',
            'payment_instructions' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'vendor_profile_id' => Auth::user()->vendorProfile->id ?? null,
            'name' => $request->name,
            'phone' => $request->phone,
            'tax_id' => $request->tax_id,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'payment_instructions' => $request->payment_instructions,
            'is_active' => true,
            'allows_pickup' => $request->has('allows_pickup'),
            'allows_local_delivery' => $request->has('allows_local_delivery'),
            'allows_national_shipping' => $request->has('allows_national_shipping'),
        ];

        // Procesar Logo si existe
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // Procesar Banner si existe
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('banners', 'public');
        }

        Store::create($data);

        return redirect()->route('dashboard')->with('success', '¡Tu tienda ha sido creada con éxito!');
    }

    /**
     * Muestra el formulario para editar la tienda existente.
     */
    public function edit()
    {
        $store = Auth::user()->store;

        if (!$store) {
            return redirect()->route('stores.create');
        }

        return view('stores.edit', compact('store'));
    }

    /**
     * Actualiza la información de la tienda.
     */
    public function update(Request $request)
    {
        $store = Auth::user()->store;

        $request->validate([
            'name' => 'required|string|max:255|unique:stores,name,' . $store->id,
            'phone' => 'nullable|string|max:20', 
            'tax_id' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'payment_instructions' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        // Datos básicos
        $store->name = $request->name;
        $store->phone = $request->phone;
        $store->tax_id = $request->tax_id;
        $store->slug = Str::slug($request->name);
        $store->description = $request->description;
        $store->payment_instructions = $request->payment_instructions;
        $store->allows_pickup = $request->has('allows_pickup');
        $store->allows_local_delivery = $request->has('allows_local_delivery');
        $store->allows_national_shipping = $request->has('allows_national_shipping');

        // Lógica de archivos (Logo)
        if ($request->hasFile('logo')) {
            if ($store->logo) { Storage::disk('public')->delete($store->logo); }
            $store->logo = $request->file('logo')->store('logos', 'public');
        }

        // Lógica de archivos (Banner)
        if ($request->hasFile('banner')) {
            if ($store->banner) { Storage::disk('public')->delete($store->banner); }
            $store->banner = $request->file('banner')->store('banners', 'public');
        }

        $store->save();

        return redirect()->route('dashboard')->with('success', 'Configuración de la tienda actualizada.');
    }

    /**
     * Muestra el detalle de un producto (Pública).
     */
    public function show($id)
    {
        $product = Product::with(['store', 'images', 'reviews.user', 'category'])->findOrFail($id);
        
        $averageRating = $product->reviews()->avg('rating') ?? 0;
        $totalReviews = $product->reviews()->count();

        return view('products.show', compact('product', 'averageRating', 'totalReviews')); 
    }
}