<x-app-layout>
    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex items-center justify-between mb-4 px-2">
                <div>
                    <h2 class="text-xl font-black text-gray-800 flex items-center gap-2">
                        <span class="bg-indigo-600 text-white px-2 py-0.5 rounded text-sm tracking-tighter">ORDEN #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        Chat con {{ $order->user->name }}
                    </h2>
                </div>
                <a href="{{ route('seller.orders.index') }}" class="text-[10px] font-black uppercase text-gray-400 hover:text-indigo-600 transition flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Volver al listado
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                
                <div class="lg:col-span-8 space-y-4">
                    <div class="bg-white shadow-sm rounded-3xl border border-gray-100 overflow-hidden flex flex-col h-[600px]">
                        
                        <div class="px-6 py-3 bg-gray-50/50 border-b border-gray-100 flex justify-between items-center">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full {{ $order->isChatActive() ? 'bg-green-500 animate-pulse' : 'bg-gray-300' }}"></span>
                                {{ $order->isChatActive() ? 'Canal Abierto' : 'Conversación Finalizada' }}
                            </span>
                            <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded {{ $order->status === 'completed' ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-600' }}">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div id="chat-container" class="flex-1 overflow-y-auto p-6 space-y-4 scroll-smooth bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-opacity-5">
                            @foreach($messages as $message)
                                <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[75%] group">
                                        <div class="px-4 py-2.5 rounded-2xl text-sm shadow-sm {{ $message->user_id === auth()->id() ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-gray-200 text-gray-800 border border-gray-300 rounded-bl-none' }}">
                                            {{ $message->message }}
                                        </div>
                                        <p class="text-[9px] mt-1 font-bold text-gray-400 uppercase {{ $message->user_id === auth()->id() ? 'text-right' : '' }}">
                                            {{ $message->created_at->format('H:i') }} 
                                            @if($message->user_id === auth()->id())
                                                <span class="{{ $message->is_read ? 'text-indigo-400' : 'text-gray-300' }}">✔✔</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="p-4 bg-white border-t border-gray-100">
                            @if($order->isChatActive())
                                <form id="chat-form" class="flex gap-2">
                                    @csrf
                                    <input type="text" id="message-input" name="message" autocomplete="off" required placeholder="Escribe un mensaje..." 
                                           class="flex-1 bg-gray-50 border-gray-100 rounded-xl text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <button type="submit" class="bg-indigo-600 text-white px-5 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-indigo-700 transition shadow-sm">
                                        Enviar
                                    </button>
                                </form>
                            @else
                                <div class="flex items-center justify-center gap-2 py-2.5 bg-gray-50 border border-dashed border-gray-200 rounded-xl text-gray-400">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span class="text-[9px] font-black uppercase tracking-widest">Chat deshabilitado por finalización de orden</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white shadow-sm rounded-3xl p-5 border border-gray-100">
                        <h3 class="text-[9px] font-black text-gray-400 uppercase tracking-[0.15em] mb-4">Gestión Comercial</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between mb-4 bg-indigo-50 p-3 rounded-2xl">
                                <span class="text-xs font-bold text-indigo-900">Monto Venta</span>
                                <span class="text-lg font-black text-indigo-600">${{ number_format($order->total_amount, 2) }}</span>
                            </div>

                            @if($order->payment_proof)
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" 
                                   class="flex items-center justify-center gap-2 w-full py-3 bg-gray-900 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-black transition shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Ver Comprobante
                                </a>
                            @endif

                            @if($order->status === 'verifying' || $order->status === 'pending')
                                <form action="{{ route('seller.orders.complete', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full py-3.5 bg-green-500 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-green-600 transition shadow-md shadow-green-50">
                                        Confirmar Pago
                                    </button>
                                </form>
                            @elseif($order->status === 'processing')
                                <div class="w-full py-3.5 bg-amber-50 text-amber-600 border border-amber-100 rounded-xl font-black text-[10px] uppercase tracking-widest text-center">
                                    Pago Confirmado - En Proceso
                                </div>
                                <p class="text-[9px] text-gray-400 text-center font-bold uppercase tracking-tighter italic">Esperando confirmación del cliente</p>
                            @elseif($order->status === 'completed')
                                <div class="w-full py-3.5 bg-blue-50 text-blue-600 border border-blue-100 rounded-xl font-black text-[10px] uppercase tracking-widest text-center">
                                    Orden Entregada
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white shadow-sm rounded-3xl p-5 border border-gray-100">
                        <h3 class="text-[9px] font-black text-gray-400 uppercase tracking-[0.15em] mb-4">Datos de Entrega</h3>
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="bg-gray-100 p-2 rounded-lg text-gray-500"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                                <div><p class="text-[9px] font-black text-gray-400 uppercase">Cliente</p><p class="text-xs font-bold text-gray-700">{{ $order->user->name }}</p></div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="bg-gray-100 p-2 rounded-lg text-gray-500"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
                                <div><p class="text-[9px] font-black text-gray-400 uppercase">Contacto</p><p class="text-xs font-bold text-gray-700">{{ $order->contact_phone }}</p></div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="bg-gray-100 p-2 rounded-lg text-gray-500"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                                <div><p class="text-[9px] font-black text-gray-400 uppercase">Dirección</p><p class="text-xs font-bold text-gray-700 leading-relaxed">{{ $order->shipping_address }}</p></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        // Configuración de Axios para Laravel
        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

        const chatContainer = document.getElementById('chat-container');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const orderId = "{{ $order->id }}";

        const scrollToBottom = () => {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        };

        if (chatForm) {
            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const msg = messageInput.value.trim();
                if (!msg) return;

                try {
                    await axios.post(`/orders/${orderId}/chat`, {
                        message: msg,
                        _token: '{{ csrf_token() }}'
                    });
                    
                    messageInput.value = '';
                    fetchMessages();
                } catch (error) {
                    console.error('Error al enviar mensaje:', error);
                }
            });
        }

        async function fetchMessages() {
            try {
                const response = await axios.get(window.location.href);
                const parser = new DOMParser();
                const doc = parser.parseFromString(response.data, 'text/html');
                const newHtml = doc.getElementById('chat-container').innerHTML;

                // Comparación limpia ignorando espacios extra
                if (chatContainer.innerHTML.trim() !== newHtml.trim()) {
                    chatContainer.innerHTML = newHtml;
                    scrollToBottom();
                }
            } catch (error) {
                console.error('Error actualizando chat:', error);
            }
        }

        // Intervalo de actualización
        setInterval(fetchMessages, 3000);

        // Scroll al inicio asegurado
        window.addEventListener('load', scrollToBottom);
        // Pequeño delay por si hay fuentes o fondos cargando tarde
        setTimeout(scrollToBottom, 100);
    </script>
</x-app-layout> 