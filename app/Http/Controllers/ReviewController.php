<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        // CORRECCIÓN: Si no viene product_id en el request, tomamos el primero de la orden
        if (!$request->has('product_id')) {
            $firstItem = $order->items->first();
            if ($firstItem) {
                $request->merge(['product_id' => $firstItem->product_id]);
            }
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:500',
        ]);

        // Verificamos que la orden sea del usuario y esté completada
        // Usamos la cadena 'completed' directamente para asegurar compatibilidad con tu DB
        if ($order->user_id !== Auth::id() || $order->status !== 'completed') {
            abort(403, 'No puedes calificar este producto aún.');
        }

        // Evitar duplicados: Un usuario solo califica una vez por producto en esa orden
        $exists = Review::where('order_id', $order->id)
                        ->where('product_id', $request->product_id)
                        ->exists();

        if ($exists) {
            return back()->with('error', 'Ya has calificado este producto.');
        }

        Review::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'order_id'   => $order->id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        // Si la petición es AJAX/Axios, podrías devolver JSON, 
        // pero como usamos un formulario estándar, redireccionamos atrás.
        return redirect()->route('orders.index')->with('success', '¡Gracias por tu reseña! Ayuda mucho a la comunidad.');
    }
}