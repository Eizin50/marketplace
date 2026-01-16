<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderChatController extends Controller
{
    /**
     * Muestra el chat de la orden (Tanto para comprador como vendedor).
     */
    public function index(Order $order)
    {
        // 1. Validar acceso
        $this->authorizeAccess($order);

        // 2. Marcar como leídos los mensajes que NO son míos (Confirma la lectura)
        OrderMessage::where('order_id', $order->id)
            ->where('user_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // 3. Obtener mensajes (Usando la relación definida en el modelo Order)
        // Asegúrate de tener public function messages() en el modelo Order
        $messages = $order->messages()->with('user')->oldest()->get();

        return view('orders.chat', compact('order', 'messages'));
    }

    /**
     * Envía un mensaje dentro del chat de la orden.
     */
    public function sendMessage(Request $request, Order $order)
    {
        $this->authorizeAccess($order);

        // Verifica si el chat sigue disponible (Método en modelo Order)
        if (method_exists($order, 'isChatActive') && !$order->isChatActive()) {
            return back()->with('error', 'El chat está cerrado porque la transacción ha finalizado.');
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        OrderMessage::create([
            'order_id' => $order->id,
            'user_id'  => Auth::id(),
            'message'  => $request->message,
            'is_read'  => false,
        ]);

        return back()->with('success', 'Mensaje enviado.');
    }

    /**
     * Valida que solo el comprador o el dueño de la tienda accedan.
     */
    private function authorizeAccess(Order $order)
    {
        $userId = Auth::id();
        $isBuyer = $order->user_id === $userId;
        $isSeller = $order->store->user_id === $userId;

        if (!$isBuyer && !$isSeller) {
            abort(403, 'No tienes permiso para acceder a este chat.');
        }
    }
} 