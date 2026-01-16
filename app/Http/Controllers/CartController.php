<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Muestra el contenido del carrito.
     */
    public function index()
    {
        // Obtenemos los productos del carrito del usuario actual
        // Cargamos las relaciones necesarias para evitar múltiples consultas a la base de datos
        $cartItems = CartItem::where('user_id', Auth::id())
            ->with(['product.store', 'product.images'])
            ->get();

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Añade un producto al carrito.
     */
    public function add(Product $product)
    {
        // 1. VALIDACIÓN: Evitar que el vendedor compre su propio producto
        if ($product->store->user_id === Auth::id()) {
            return redirect()->back()->with('error', 'No puedes añadir tus propios productos al carrito.');
        }

        // 2. LÓGICA DE GUARDADO:
        // Buscamos si el producto ya está en el carrito de este usuario
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $product->id)
                            ->first();

        if ($cartItem) {
            // Si ya existe, aumentamos la cantidad
            $cartItem->increment('quantity');
        } else {
            // Si no existe, creamos el registro nuevo
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => 1
            ]);
        }

        // 3. REDIRECCIÓN CONTEXTUAL (Modificado para mejorar la experiencia):
        // Intentamos obtener la URL de origen que guardamos en ProductController@show
        $backUrl = session()->pull('url_before_product');

        if ($backUrl) {
            // Si existe un origen (Tienda o Home), volvemos allí con el mensaje de éxito
            return redirect()->to($backUrl)->with('success', '¡Producto añadido! Puedes seguir comprando.');
        }

        // Si no hay rastro en la sesión, volvemos a la página anterior (Detalle)
        return redirect()->back()->with('success', 'Producto añadido correctamente.');
    }

    /**
     * Elimina un producto específico del carrito.
     */
    public function destroy(CartItem $cartItem)
    {
        // VALIDACIÓN DE SEGURIDAD:
        // Verificamos que el item del carrito pertenezca realmente al usuario logueado
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Acción no autorizada.');
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }
}