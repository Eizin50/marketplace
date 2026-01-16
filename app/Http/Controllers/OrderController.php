<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\OrderMessage;
use App\Models\Dispute;
use App\Events\DisputeUpdated; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Muestra el historial de compras dividido en Activas y Completadas.
     */
    public function index()
    {
        $userId = Auth::id();

        $orders = Order::where('user_id', $userId)
            ->with(['store', 'items.product', 'dispute'])
            ->withCount(['messages as unread_count' => function ($query) use ($userId) {
                $query->where('user_id', '!=', $userId)
                     ->where('is_read', false);
            }])
            ->latest()
            ->get();

        // Marcamos mensajes como leídos al entrar a la vista general
        foreach ($orders as $order) {
            if ($order->unread_count > 0) {
                $order->messages()
                    ->where('user_id', '!=', $userId)
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
            }
        }

        return view('orders.index', compact('orders'));
    }

    /**
     * Valida internamente si una orden aún puede ser disputada (Límite 5 días).
     */
    private function checkDisputeAvailability(Order $order)
    {
        // Si ya tiene una disputa, no está disponible para "crear" una nueva
        if ($order->status === 'disputed' || $order->dispute) return false;

        if ($order->status === 'completed' && $order->customer_confirmed_at) {
            $deadline = Carbon::parse($order->customer_confirmed_at)->addDays(5);
            return now()->lessThanOrEqualTo($deadline);
        }

        // Si está en procesamiento, enviado o verificado, es disputable
        return in_array($order->status, ['processing', 'shipped', 'verifying', 'pending']);
    }

    public function sendMessage(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $order->messages()->create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'is_read' => false
        ]);

        return response()->json(['success' => true]);
    }

    public function getMessagesHtml(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $order->messages()
            ->where('user_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $order->messages()->orderBy('created_at', 'asc')->get();
        $html = '';

        foreach ($messages as $message) {
            $isMe = $message->user_id === Auth::id();
            $alignment = $isMe ? 'justify-end' : 'justify-start';
            $bgColor = $isMe ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-800';
            $rounded = $isMe ? 'rounded-tr-none' : 'rounded-tl-none';

            $html .= '
            <div class="flex ' . $alignment . ' mb-2">
                <div class="max-w-[85%] p-3 rounded-2xl text-sm ' . $bgColor . ' ' . $rounded . ' shadow-sm">
                    <p class="leading-relaxed">' . e($message->message) . '</p>
                    <div class="flex items-center justify-end gap-1 mt-1 opacity-70">
                        <span class="text-[9px]">' . $message->created_at->format('H:i A') . '</span>
                    </div>
                </div>
            </div>';
        }

        if ($messages->isEmpty()) {
            $html = '<p class="text-center text-[10px] text-gray-400 font-bold uppercase py-4">Inicia un chat para coordinar</p>';
        }

        return response($html);
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_method' => 'required|string',
            'shipping_address' => 'required|string|max:500',
            'contact_phone' => 'required|string|max:20',
        ]);

        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'El carrito está vacío.');
        }

        $itemsByStore = $cartItems->groupBy(function ($item) {
            return $item->product->store_id;
        });

        $createdOrderIds = [];

        DB::transaction(function () use ($itemsByStore, $request, &$createdOrderIds) {
            foreach ($itemsByStore as $storeId => $items) {
                
                $total = $items->sum(function ($item) {
                    return $item->product->price * $item->quantity;
                });

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'store_id' => $storeId,
                    'total_amount' => $total,
                    'status' => 'pending', 
                    'shipping_method' => $request->shipping_method,
                    'shipping_address' => $request->shipping_address,
                    'contact_phone' => $request->contact_phone,
                ]);

                $createdOrderIds[] = $order->id;

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price, 
                    ]);
                }
            }
            CartItem::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('orders.success')->with('recent_order_ids', $createdOrderIds);
    }

    public function success()
    {
        $recentOrderIds = session('recent_order_ids');
        if (!$recentOrderIds) return redirect()->route('orders.index');

        $orders = Order::with(['store', 'items.product'])
            ->whereIn('id', $recentOrderIds)
            ->where('user_id', Auth::id())
            ->get();

        return view('orders.success', compact('orders'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'El comprobante ya fue enviado o la orden está en proceso.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('proofs', 'public');
            
            $order->update([
                'payment_proof' => $path,
                'proof_submitted_at' => now(),
                'status' => 'verifying', 
            ]);
        }

        return back()->with('success', 'Comprobante enviado. El vendedor lo revisará pronto.');
    }

    /**
     * Confirma la recepción y activa la señal para mostrar el formulario de reseña.
     */
    public function confirmReception(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        // Si ya está completada, no hace nada
        if ($order->status === 'completed') {
            return back()->with('error', 'Este pedido ya fue confirmado anteriormente.');
        }

        // FLUJO CORREGIDO: Solo se confirma si el vendedor ya puso el estado en 'processing'
        if ($order->status !== 'processing') {
            return back()->with('error', 'Aún no puedes confirmar la recepción. El vendedor debe verificar tu pago primero.');
        }

        $order->update([
            'customer_confirmed_at' => now(),
            'status' => 'completed',
        ]);

        // Retornamos con la variable flash 'show_review_modal' para disparar el formulario en la vista
        return back()->with('success', '¡Excelente! Pedido finalizado con éxito.')
                     ->with('show_review_modal', $order->id);
    }

    // --- SECCIÓN DE DISPUTAS ---

    public function showDisputeForm(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        
        if ($order->dispute) {
            return redirect()->route('orders.index')->with('info', 'Ya existe una disputa activa para este pedido.');
        }

        if (!$this->checkDisputeAvailability($order)) {
            return redirect()->route('orders.index')->with('error', 'No es posible abrir una disputa para este pedido.');
        }

        return view('orders.dispute', compact('order'));
    }

    public function storeDispute(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->dispute) {
            return redirect()->route('orders.index')->with('error', 'Ya hay una disputa en curso para este pedido.');
        }
        
        if (!$this->checkDisputeAvailability($order)) {
            return redirect()->route('orders.index')->with('error', 'Plazo de disputa vencido.');
        }

        $request->validate([
            'reason' => 'required|string',
            'description' => 'required|string|min:10',
            'evidence_files.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $paths = [];
        if ($request->hasFile('evidence_files')) {
            foreach ($request->file('evidence_files') as $file) {
                $paths[] = $file->store('dispute-evidence', 'public');
            }
        }

        $snapshot = [
            'order_total' => (string) $order->total_amount,
            'confirmed_at' => $order->customer_confirmed_at ? $order->customer_confirmed_at->toDateTimeString() : 'N/A',
            'dispute_time' => now()->toDateTimeString(),
            'seller_store' => $order->store->name ?? 'N/A',
            'seller_tax_id' => $order->store->tax_id ?? 'N/A',
            'seller_balance' => (string) ($order->store->balance ?? '0.00'),
            'order_shipping_address' => $order->shipping_address ?? 'N/A',
        ];

        $dispute = new Dispute();
        $dispute->order_id = $order->id;
        $dispute->complainant_id = Auth::id();
        $dispute->reason = $request->reason; 
        $dispute->description = $request->description;
        $dispute->evidence_files = $paths;
        $dispute->status = 'pending';
        $dispute->snapshot_data = $snapshot; 
        $dispute->reporter_ip = $request->ip();
        $dispute->reporter_user_agent = $request->userAgent();
        
        $dispute->save();

        // Actualizar estado de la orden
        $order->update(['status' => 'disputed']);

        return redirect()->route('orders.index')->with('success', 'Disputa enviada correctamente.');
    }

    public function addDisputeEvidence(Request $request, Dispute $dispute)
    {
        if ($dispute->complainant_id !== Auth::id()) abort(403);
        
        $request->validate([
            'evidence' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $currentFiles = $dispute->evidence_files ?? [];
        
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('dispute-evidence', 'public');
            $currentFiles[] = $path;
        }

        $dispute->update(['evidence_files' => $currentFiles]);

        $history = $dispute->chat_history ?? [];
        $history[] = [
            'sender' => 'customer',
            'message' => '📎 [Se ha adjuntado una nueva evidencia fotográfica]',
            'created_at' => now()->toDateTimeString(),
        ];
        $dispute->update(['chat_history' => $history]);

        broadcast(new DisputeUpdated($dispute))->toOthers();

        if ($request->expectsJson()) {
            return response()->json(['chat_history' => $dispute->chat_history]);
        }

        return back()->with('success', 'Evidencia añadida.');
    }

    public function sendDisputeMessage(Request $request, Dispute $dispute)
    {
        if ($dispute->complainant_id !== Auth::id()) abort(403);

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $history = $dispute->chat_history ?? [];
        $history[] = [
            'sender' => 'customer',
            'message' => $request->message,
            'created_at' => now()->toDateTimeString(),
        ];

        $dispute->update(['chat_history' => $history]);

        broadcast(new DisputeUpdated($dispute))->toOthers();

        if ($request->expectsJson()) {
            return response()->json(['chat_history' => $dispute->chat_history]);
        }

        return back()->with('success', 'Mensaje enviado.');
    }
}