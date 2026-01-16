<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-xl text-gray-800 tracking-tight">Panel de Compras</h2>
            <div class="flex gap-4">
                <a href="{{ route('welcome') }}" class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-xs font-black hover:bg-indigo-100 transition">TIENDA</a>
            </div>
        </div>
    </x-slot>

    <div x-data="{ 
            openDispute: null, 
            chatMessages: [], 
            newMessage: '',
            showReview: {{ session('show_review_modal') ? 'true' : 'false' }},
            reviewOrderId: '{{ session('show_review_modal') }}',
            initChat(disputeId, history) {
                this.openDispute = disputeId;
                this.chatMessages = Array.isArray(history) ? history : [];
            },
            async sendMessage(disputeId) {
                if(!this.newMessage.trim()) return;
                const response = await axios.post(`/disputes/${disputeId}/send-message`, { message: this.newMessage });
                this.chatMessages = response.data.chat_history;
                this.newMessage = '';
            }
         }" 
         class="bg-gray-100 min-h-screen py-6">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- COLUMNA IZQUIERDA: PEDIDOS ACTIVOS --}}
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="flex items-center justify-between text-sm font-black text-gray-500 uppercase tracking-widest px-2">
                        <span>Pedidos en Proceso</span>
                        <span class="bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full text-[10px]">
                            {{ $orders->whereNotIn('status', ['completed', 'cancelled'])->count() }} Activos
                        </span>
                    </h3>

                    <div class="overflow-y-auto pr-2 custom-scrollbar" style="max-height: 80vh;">
                        <div class="grid grid-cols-1 gap-4">
                            @forelse($orders->whereNotIn('status', ['completed', 'cancelled']) as $order)
                                @php 
                                    $firstItem = $order->items->first();
                                    $quantity = $order->items->sum('quantity');
                                    $canConfirm = $order->status === 'processing';
                                @endphp
                                <div class="bg-white rounded-2xl border {{ $canConfirm ? 'border-green-400 ring-2 ring-green-100' : 'border-gray-200' }} shadow-sm overflow-hidden flex flex-col sm:flex-row transition-all">
                                    
                                    {{-- Foto del Producto --}}
                                    <div class="w-full sm:w-40 h-40 sm:h-auto bg-gray-200 relative flex-shrink-0">
                                        @if($firstItem && $firstItem->product && $firstItem->product->image)
                                            <img src="{{ asset('storage/' . $firstItem->product->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100 text-[10px] font-bold">SIN FOTO</div>
                                        @endif
                                        <div class="absolute top-2 left-2 bg-black/60 backdrop-blur-md text-white text-[10px] px-2 py-1 rounded font-bold">
                                            {{ $quantity }} Art.
                                        </div>
                                    </div>

                                    <div class="flex-1 p-5 flex flex-col justify-between">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-black text-gray-900 uppercase text-sm">{{ $order->store->name ?? 'Tienda' }}</h4>
                                                <p class="text-[10px] font-bold text-gray-400">ORD-#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-[9px] font-black px-2 py-1 rounded {{ $order->status === 'disputed' ? 'bg-red-100 text-red-600' : 'bg-indigo-50 text-indigo-600' }} uppercase">
                                                    {{ $order->status }}
                                                </span>
                                                @if($canConfirm)
                                                    <p class="text-[8px] text-green-600 font-black mt-1 animate-pulse uppercase">¡Pago Verificado!</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4 my-3 bg-gray-50 p-3 rounded-xl">
                                            <div>
                                                <p class="text-[9px] font-black text-gray-400 uppercase">Total</p>
                                                <p class="text-lg font-black text-indigo-600">${{ number_format($order->total_amount, 2) }}</p>
                                            </div>
                                            @if($order->proof_submitted_at)
                                            <div class="ml-auto text-right">
                                                <p class="text-[8px] font-bold text-gray-400 uppercase">Pago Enviado</p>
                                                <p class="text-[10px] font-bold text-gray-700">{{ $order->proof_submitted_at->diffForHumans() }}</p>
                                            </div>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            @if(!$order->payment_proof)
                                                <form action="{{ route('orders.uploadProof', $order) }}" method="POST" enctype="multipart/form-data" class="flex-1">
                                                    @csrf
                                                    <label class="w-full flex items-center justify-center gap-2 bg-indigo-600 text-white py-2 rounded-xl text-[10px] font-black hover:bg-indigo-700 cursor-pointer transition">
                                                        <input type="file" name="payment_proof" class="hidden" onchange="this.form.submit()">
                                                        Subir Comprobante de Pago
                                                    </label>
                                                </form>
                                            @elseif($canConfirm)
                                                <form action="{{ route('orders.confirmReception', $order) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button class="w-full bg-green-600 text-white py-2 rounded-xl text-[10px] font-black hover:bg-green-700 transition shadow-lg shadow-green-100">
                                                        CONFIRMAR RECEPCIÓN
                                                    </button>
                                                </form>
                                            @else
                                                <button disabled class="flex-1 bg-gray-100 text-gray-400 py-2 rounded-xl text-[10px] font-black cursor-not-allowed uppercase">
                                                    {{ $order->status === 'verifying' ? 'Verificando Pago...' : 'Esperando Vendedor' }}
                                                </button>
                                            @endif
                                            
                                            <a href="{{ route('orders.chat', $order->id) }}" class="px-4 py-2 border border-gray-200 rounded-xl text-[10px] font-black text-gray-600 hover:bg-gray-50 uppercase tracking-widest">Chat</a>
                                            
                                            @if($order->status === 'disputed')
                                                <button @click="initChat({{ $order->dispute->id }}, {{ json_encode($order->dispute->chat_history ?? []) }})" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase">Ver Reclamo</button>
                                            @else
                                                <a href="{{ route('orders.dispute', $order->id) }}" class="px-4 py-2 bg-gray-50 text-gray-400 rounded-xl text-[10px] font-black hover:text-red-600 transition">Disputar</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white rounded-2xl p-10 text-center border-2 border-dashed border-gray-200">
                                    <p class="text-xs font-bold text-gray-400 uppercase">Sin pedidos activos</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- COLUMNA DERECHA: HISTORIAL --}}
                <div class="lg:col-span-1 space-y-4">
                    <h3 class="text-sm font-black text-gray-500 uppercase tracking-widest px-2">Completadas</h3>
                    <div class="space-y-3">
                        @forelse($orders->where('status', 'completed') as $order)
                            <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm flex items-center gap-3">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-[10px] font-black text-gray-800 truncate uppercase">{{ $order->store->name ?? 'Tienda' }}</h4>
                                    <p class="text-[11px] font-black text-green-600 leading-none mt-1">${{ number_format($order->total_amount, 2) }}</p>
                                    <p class="text-[8px] text-gray-300 mt-1 uppercase font-bold">ID: #{{ $order->id }}</p>
                                </div>
                                <div class="flex flex-col gap-1 items-end">
                                    <span class="text-[8px] font-black text-green-500 bg-green-50 px-1 rounded uppercase">ENTREGADO</span>
                                    <div class="flex gap-1">
                                        <a href="{{ route('orders.chat', $order->id) }}" class="p-1.5 bg-gray-50 rounded text-gray-400 hover:text-indigo-600">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-[10px] text-center text-gray-400 font-bold py-10 uppercase">Sin historial</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL DE CALIFICACIÓN AUTOMÁTICO --}}
        <div x-show="showReview" 
             class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             x-cloak>
            <div @click.away="showReview = false" 
                 class="bg-white rounded-3xl max-w-md w-full p-8 shadow-2xl transform transition-all border border-gray-100">
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-black text-gray-900 uppercase">¡Pedido Recibido!</h2>
                    <p class="text-xs font-bold text-gray-500 mt-2 uppercase tracking-tight">Tu opinión ayuda a la comunidad</p>
                </div>

                <form :action="`/orders/${reviewOrderId}/review`" method="POST" class="mt-6 space-y-6">
                    @csrf
                    {{-- Estrellas --}}
                    <div class="flex flex-col items-center">
                        <div class="flex gap-2" x-data="{ rating: 5 }">
                            <template x-for="i in 5">
                                <button type="button" @click="rating = i" class="transition-transform active:scale-90">
                                    <svg class="w-10 h-10" :class="i <= rating ? 'text-yellow-400 fill-current' : 'text-gray-200'" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            </template>
                            <input type="hidden" name="rating" :value="rating">
                        </div>
                    </div>

                    {{-- Comentario --}}
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-2">Tu Comentario</label>
                        <textarea name="comment" required
                                  class="w-full bg-gray-50 border-none rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 h-24 placeholder-gray-300"
                                  placeholder="¿Cómo fue tu experiencia con el vendedor?"></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="showReview = false"
                                class="flex-1 px-4 py-3 bg-gray-100 text-gray-500 rounded-2xl text-xs font-black hover:bg-gray-200 transition uppercase">
                            Más tarde
                        </button>
                        <button type="submit" 
                                class="flex-[2] px-4 py-3 bg-indigo-600 text-white rounded-2xl text-xs font-black hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 uppercase">
                            Publicar Reseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>