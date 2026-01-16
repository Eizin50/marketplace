<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtenemos el usuario autenticado
        $user = Auth::user();
        
        // Intentamos obtener la tienda vinculada (Usará la relación que definimos en User.php)
        $store = $user->store;

        /**
         * Lógica tipo AliExpress:
         * Si el usuario NO tiene tienda, no lo expulsamos. 
         * Simplemente enviamos una colección vacía de productos y la variable $store como null.
         * La vista se encargará de mostrar el botón "Crear Tienda" en lugar de la tabla.
         */
        $products = $store 
            ? Product::where('store_id', $store->id)->get() 
            : collect();

        return view('dashboard', compact('products', 'store'));
    }

    public function create()
    {
        // Verificamos que tenga tienda antes de permitirle ver el formulario de productos
        $store = Auth::user()->store;

        if (!$store) {
            return redirect()->route('dashboard')->with('error', 'Primero debes configurar tu tienda.');
        }

        $categories = Category::all();
        return view('products.create', compact('categories'));
    }
}