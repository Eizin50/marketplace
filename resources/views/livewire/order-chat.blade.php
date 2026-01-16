<div class="py-6 bg-gray-100 min-h-screen">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-4 px-2">
            <div>
                <h2 class="text-xl font-black text-gray-800 flex items-center gap-2">
                    <span class="bg-indigo-600 text-white px-2 py-0.5 rounded text-sm tracking-tighter">ORDEN #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                    Chat con {{ Auth::id() === $order->user_id ? $order->store->name : $order->user->name }}
                </h2>
            </div>
            <a href="{{ Auth::id() === $order->user_id ? route('orders.index') : route('seller.orders.index') }}" class="text-[10px] font-black uppercase text-gray-400 hover:text-indigo-600 transition flex items-center gap-1">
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
                                            <span class="{{ $message->is_read ? 'text-indigo-500' : 'text-gray-300' }} font-black">
                                                {{ $message->is_read ? '✔✔' : '✔' }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="p-4 bg-white border-t border-gray-100">
                        @if($order->isChatActive())
                            <form wire:submit.prevent="sendMessage" class="flex gap-2">
                                <input type="text" wire:model="message" id="message-input" autocomplete="off" required placeholder="Escribe un mensaje..." 
                                       class="flex-1 bg-gray-50 border-gray-100 rounded-xl text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                <button type="submit" wire:loading.attr="disabled" class="bg-indigo-600 text-white px-5 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-indigo-700 transition shadow-sm disabled:opacity-50">
                                    Enviar
                                </button>
                            </form>
                        @else
                            <div class="flex items-center justify-center gap-2 py-2.5 bg-gray-50 border border-dashed border-gray-200 rounded-xl text-gray-400">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span class="text-[9px] font-black uppercase tracking-widest">Chat deshabilitado</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white shadow-sm rounded-3xl p-5 border border-gray-100 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Monto de la Orden</p>
                    <p class="text-2xl font-black text-indigo-600">${{ number_format($order->total_amount, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function scrollToBottom() {
            const container = document.getElementById('chat-container');
            if(container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        window.addEventListener('load', scrollToBottom);
        
        document.addEventListener('livewire:initialized', () => {
            // Escuchar el evento de lectura directamente desde el navegador para refrescar tildes
            if (typeof Echo !== 'undefined') {
                Echo.private(`order.{{ $order->id }}`)
                    .listen('MessageRead', (e) => {
                        Livewire.dispatch('$refresh');
                    });
            }

            Livewire.hook('morph.updated', ({ el, component }) => {
                scrollToBottom();
            });

            Livewire.on('message-sent', () => {
                const input = document.getElementById('message-input');
                if(input) input.value = '';
                setTimeout(scrollToBottom, 30);
            });
        });
    </script>
</div>