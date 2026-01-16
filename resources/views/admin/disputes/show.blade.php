<x-app-layout>
    <div class="py-6 bg-gray-900 min-h-screen">
        <div class="max-w-[1600px] mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6 bg-red-600 p-4 rounded-2xl shadow-lg shadow-red-900/20">
                <div class="flex items-center gap-4">
                    <span class="bg-white text-red-600 px-3 py-1 rounded-full text-xs font-black">CASO #{{ $dispute->id }}</span>
                    <h2 class="text-white font-black uppercase tracking-tighter text-xl">Sala de Mediación Forense</h2>
                </div>
                {{-- Volver al panel de Filament --}}
                <a href="/paneladmin/disputes" class="text-white/80 hover:text-white text-xs font-bold uppercase tracking-widest">← Volver al Panel</a>
            </div>

            <div class="grid grid-cols-12 gap-6">
                {{-- COLUMNA IZQUIERDA: DATOS --}}
                <div class="col-span-3 space-y-6">
                    <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Involucrados</h4>
                        <div class="space-y-4">
                            <div class="p-3 bg-blue-50 rounded-2xl border border-blue-100">
                                <p class="text-[9px] font-black text-blue-500 uppercase">Comprador</p>
                                <p class="font-bold text-gray-900">{{ $dispute->order->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $dispute->order->user->email }}</p>
                            </div>
                            <div class="p-3 bg-indigo-50 rounded-2xl border border-indigo-100">
                                <p class="text-[9px] font-black text-indigo-500 uppercase">Vendedor</p>
                                <p class="font-bold text-gray-900">{{ $dispute->order->store->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Pedido</h4>
                        <div class="text-xs space-y-2">
                            <div class="flex justify-between"><span>Total:</span><span class="font-bold">${{ $dispute->order->total_amount }}</span></div>
                            <hr class="my-2">
                            @foreach($dispute->order->items as $item)
                                <p class="font-medium">• {{ $item->product->name }} (x{{ $item->quantity }})</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- COLUMNA CENTRAL: CHAT --}}
                <div class="col-span-6 space-y-6">
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 flex flex-col h-[600px]">
                        <div class="p-5 border-b flex justify-between items-center bg-gray-50 rounded-t-3xl">
                            <span class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Logs de Conversación</span>
                        </div>
                        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50/50">
                            @forelse($dispute->order->messages as $msg)
                                <div class="flex flex-col {{ $msg->user_id == $dispute->order->user_id ? 'items-start' : 'items-end' }}">
                                    <div class="max-w-[80%] p-4 rounded-2xl text-sm {{ $msg->user_id == $dispute->order->user_id ? 'bg-white text-gray-800' : 'bg-indigo-600 text-white' }} shadow-sm">
                                        <p class="text-[9px] font-black uppercase opacity-60 mb-1">{{ $msg->user->name }}</p>
                                        {{ $msg->message }}
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-gray-400 text-xs mt-10 uppercase">Sin mensajes</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="bg-red-50 rounded-3xl p-6 border-2 border-dashed border-red-200">
                        <p class="text-sm font-bold text-gray-800 italic">"{{ $dispute->description }}"</p>
                    </div>
                </div>

                {{-- COLUMNA DERECHA: ACCIONES --}}
                <div class="col-span-3 space-y-6">
                    <div class="bg-gray-800 rounded-3xl p-6 shadow-2xl text-white">
                        <h4 class="text-[10px] font-black text-red-400 uppercase tracking-widest mb-6">Veredicto</h4>
                        <form action="{{ route('admin.disputes.resolve', $dispute) }}" method="POST" class="space-y-6">
                            @csrf
                            <select name="resolution" class="w-full bg-gray-700 border-none rounded-xl text-xs font-bold text-white focus:ring-red-500" required>
                                <option value="">Seleccione...</option>
                                <option value="refund_full">Reembolso Total</option>
                                <option value="release_payment">Liberar Pago</option>
                            </select>
                            <textarea name="admin_comment" rows="4" class="w-full bg-gray-700 border-none rounded-xl text-xs text-white" placeholder="Justificación..." required></textarea>
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-4 rounded-xl text-[10px] font-black uppercase tracking-widest transition">
                                Ejecutar Veredicto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>