<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerOrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $store = $user->store;

        if (!$store) {
            return redirect()->route('stores.create')->with('info', 'Debes crear una tienda primero.');
        }

        // Cargamos órdenes activas (Pendientes, Verificando pago o En Proceso)
        $pending = Order::where('store_id', $store->id)
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_VERIFYING, Order::STATUS_PROCESSING])
            ->with(['user', 'items.product'])
            ->withCount(['messages as unread_count' => function($query) {
                $query->where('user_id', '!=', Auth::id())->where('is_read', false);
            }])
            ->latest()
            ->get();

        // Cargamos las completadas (Solo las que ya están finalizadas)
        $completed = Order::where('store_id', $store->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->with(['user', 'items.product'])
            ->withCount(['messages as unread_count' => function($query) {
                $query->where('user_id', '!=', Auth::id())->where('is_read', false);
            }])
            ->latest()
            ->get();

        return view('seller.orders.index', compact('pending', 'completed'));
    }

    public function markAsCompleted(Order $order)
    {
        // Verificación de seguridad: Que la orden pertenezca a la tienda del usuario logueado
        if (!$order->store || $order->store_id !== Auth::user()->store->id) {
            abort(403, 'No tienes permiso para gestionar esta orden.');
        }

        // Si el vendedor confirma el pago, pasa a PROCESANDO (en preparación/envío)
        // El estado COMPLETADO lo debería dar el flujo final o el cliente al recibir.
        $order->update([
            'status' => Order::STATUS_PROCESSING,
            'seller_confirmed_at' => now(),
        ]);

        return back()->with('success', 'Pago verificado. El pedido ahora aparece como "En Proceso".');
    }
}