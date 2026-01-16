<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-tight">
            ¡Pedido Realizado!
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Encabezado de Éxito --}}
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 text-green-600 rounded-full mb-4 shadow-sm">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-3xl font-black text-gray-900 tracking-tighter">¡Gracias por tu compra!</h3>
                <p class="text-gray-500 mt-2 font-medium">Tu pedido ha sido registrado y enviado a los vendedores.</p>
            </div>

            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
                        {{-- Info de la Orden --}}
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Orden #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                                <h4 class="text-lg font-bold text-gray-900">{{ $order->store->name }}</h4>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total a Pagar</p>
                                <p class="text-xl font-black text-indigo-600">${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>

                        {{-- Instrucciones de Pago --}}
                        <div class="p-8">
                            <div class="flex items-start gap-4 mb-6">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="font-bold text-gray-900 mb-1 uppercase text-xs tracking-wider">Instrucciones del Vendedor:</h5>
                                    <div class="text-gray-600 text-sm leading-relaxed bg-gray-50 p-4 rounded-2xl border border-gray-100 italic">
                                        {!! nl2br(e($order->store->payment_instructions)) !!}
                                    </div>
                                </div>
                            </div>

                            {{-- Resumen de productos de esta orden --}}
                            <div class="space-y-3">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Resumen de productos:</p>
                                @foreach($order->items as $item)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">{{ $item->quantity }}x {{ $item->product->name }}</span>
                                        <span class="font-bold text-gray-700">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Botones de Acción --}}
            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('welcome') }}" class="flex-1 text-center bg-gray-900 text-white py-4 rounded-2xl font-bold text-sm hover:bg-gray-800 transition shadow-lg uppercase tracking-widest">
                    Seguir Comprando
                </a>
                <button onclick="window.print()" class="flex-1 text-center bg-white text-gray-600 border border-gray-200 py-4 rounded-2xl font-bold text-sm hover:bg-gray-50 transition uppercase tracking-widest">
                    Imprimir Comprobante
                </button>
            </div>

            <p class="text-center mt-8 text-xs text-gray-400 font-medium px-4">
                Se ha enviado un correo de confirmación con estos detalles. Recuerda que el marketplace no gestiona los pagos, debes contactar directamente al vendedor.
            </p>
        </div>
    </div>
</x-app-layout>