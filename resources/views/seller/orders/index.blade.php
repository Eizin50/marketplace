<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">Gestión de Ventas</h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-2xl shadow-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <div class="flex items-center px-4">
                    <div class="text-sm font-black uppercase tracking-widest text-indigo-600 border-b-4 border-indigo-600 pb-2">
                        Ventas Activas ({{ $pending->count() }})
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                {{-- border-separate y border-spacing crean el espacio entre las tarjetas --}}
                <table class="w-full text-left border-separate" style="border-spacing: 0 15px;">
                    <thead>
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                            <th class="pb-2 px-6">Pedido</th>
                            <th class="pb-2 px-4">Cliente / Chat</th>
                            <th class="pb-2 px-4">Productos Detalle</th>
                            <th class="pb-2 px-4">Total</th>
                            <th class="pb-2 px-4 text-right">Comprobante / Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pending as $order)
                            <tr class="bg-white shadow-sm group hover:shadow-md transition-all">
                                {{-- Celda inicial con bordes redondeados izquierdos --}}
                                <td class="py-6 px-6 font-bold text-gray-900 uppercase rounded-l-[2rem]">
                                    <span class="text-[10px] text-gray-400 block font-black">ID</span>
                                    #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                </td>
                                
                                <td class="py-6 px-4 text-sm">
                                    <p class="font-bold text-gray-800">{{ $order->user->name }}</p>
                                    <a href="{{ route('orders.chat', $order) }}" class="inline-flex items-center mt-1 text-indigo-600 hover:text-indigo-800 font-bold text-xs relative group">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                                        Ir al Chat
                                        @if($order->unread_count > 0)
                                            <span class="ml-2 bg-red-500 text-white text-[9px] px-1.5 py-0.5 rounded-full animate-bounce shadow-sm font-black">
                                                {{ $order->unread_count }}
                                            </span>
                                        @endif
                                    </a>
                                </td>

                                <td class="py-6 px-4 text-xs text-gray-600">
                                    <div class="space-y-2 max-w-xs">
                                        @foreach($order->items as $item)
                                            <div class="flex items-center gap-3 bg-gray-50 p-2 rounded-2xl border border-gray-100/50">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="w-10 h-10 rounded-xl object-cover shadow-sm border border-white">
                                                @endif
                                                <div class="flex-1">
                                                    <p class="font-bold text-gray-800 leading-tight">{{ $item->product->name }}</p>
                                                    <p class="text-[10px] text-gray-400 font-black uppercase">
                                                        {{ $item->quantity }}x <span class="text-indigo-500 font-bold">${{ number_format($item->price, 2) }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="py-6 px-4">
                                    <div class="font-black text-indigo-600 text-xl">
                                        <span class="text-[9px] block text-gray-400 font-black uppercase tracking-tighter">Total Cobrado</span>
                                        ${{ number_format($order->total_amount, 2) }}
                                    </div>
                                </td>

                                {{-- Celda final con bordes redondeados derechos --}}
                                <td class="py-6 px-6 text-right rounded-r-[2rem]">
                                    <div class="flex flex-col items-end gap-2">
                                        @if($order->payment_proof)
                                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase hover:bg-green-100 transition border border-green-100 shadow-sm">Ver Comprobante</a>
                                        @else
                                            <span class="px-4 py-1.5 bg-gray-50 text-gray-400 rounded-full text-[10px] font-black uppercase border border-gray-100">Pago Pendiente</span>
                                        @endif

                                        @if($order->status === \App\Models\Order::STATUS_VERIFYING)
                                            <form action="{{ route('seller.orders.complete', $order) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-2xl text-[10px] font-black uppercase hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 active:scale-95">Confirmar Pago</button>
                                            </form>
                                        @else
                                            <span class="px-4 py-2 bg-orange-50 text-orange-600 border border-orange-100 rounded-xl text-[10px] font-black uppercase shadow-sm">
                                                {{ $order->status === 'processing' ? 'En Preparación' : 'Esperando' }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white">
                                <td colspan="5" class="py-20 text-center text-gray-400 italic font-bold rounded-[2rem] shadow-sm">No hay ventas activas por el momento.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Historial de Completadas --}}
            @if($completed->count() > 0)
            <div class="mt-16 mb-12">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6 px-4">Historial de Ventas Finalizadas</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($completed as $order)
                        <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all group overflow-hidden relative">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <span class="text-[10px] font-black text-gray-300 block uppercase">Pedido</span>
                                    <span class="font-bold text-gray-900">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <span class="text-[9px] font-black text-green-600 uppercase bg-green-50 px-3 py-1.5 rounded-full border border-green-100">Completada</span>
                            </div>

                            <div class="mb-6">
                                <p class="text-[10px] font-black text-gray-300 uppercase mb-1">Cliente</p>
                                <p class="font-bold text-gray-800">{{ $order->user->name }}</p>
                            </div>
                            
                            <div class="space-y-3 mb-6 bg-gray-50/50 p-4 rounded-3xl border border-gray-50">
                                @foreach($order->items as $item)
                                    <div class="flex justify-between items-center text-[10px]">
                                        <span class="text-gray-600 font-medium">
                                            <span class="font-black text-indigo-500">{{ $item->quantity }}x</span> {{ $item->product->name }}
                                        </span>
                                        <span class="font-black text-gray-400">${{ number_format($item->price, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between border-t border-gray-50 pt-5 mt-2">
                                <div>
                                    <p class="text-[9px] text-gray-400 font-black uppercase">Monto Total</p>
                                    <p class="text-2xl font-black text-indigo-600">${{ number_format($order->total_amount, 2) }}</p>
                                </div>
                                <a href="{{ route('orders.chat', $order) }}" class="w-12 h-12 flex items-center justify-center bg-gray-50 text-gray-400 rounded-2xl hover:text-indigo-600 hover:bg-indigo-50 transition-all relative group-hover:scale-110 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                                    @if($order->unread_count > 0)
                                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[8px] w-5 h-5 flex items-center justify-center rounded-full font-black shadow-lg">
                                            {{ $order->unread_count }}
                                        </span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        function checkNotifications() {
            fetch("{{ route('api.notifications') }}")
                .then(r => r.json())
                .then(data => {
                    const badge = document.getElementById('badge-seller');
                    if (badge) {
                        badge.innerText = data.unreadSeller;
                        badge.classList.toggle('hidden', data.unreadSeller === 0);
                    }
                }).catch(e => console.error("Error sync:", e));
        }
        setInterval(checkNotifications, 10000);
    </script>
</x-app-layout>