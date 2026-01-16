<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-tight">
            {{ __('Tu Carrito de Compras') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Mensajes de estado --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($cartItems->isEmpty())
                <div class="bg-white p-16 text-center rounded-2xl border border-gray-200 shadow-sm">
                    <div class="mb-4 text-gray-300">
                        <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Tu carrito está vacío</h3>
                    <p class="text-gray-500 mt-2 mb-8 text-sm">Parece que aún no has añadido productos a tu lista.</p>
                    <a href="{{ route('welcome') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 uppercase tracking-widest">
                        Explorar Catálogo
                    </a>
                </div>
            @else
                <div class="flex flex-col lg:flex-row gap-8 items-start">
                    
                    {{-- IZQUIERDA: LISTADO POR TIENDA --}}
                    <div class="flex-1 space-y-6">
                        @php 
                            $groupedItems = $cartItems->groupBy(fn($item) => $item->product->store->name); 
                        @endphp

                        @foreach($groupedItems as $storeName => $items)
                            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        <span class="text-xs font-bold text-gray-600 uppercase tracking-widest">Tienda: {{ $storeName }}</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-1 bg-indigo-50 text-indigo-600 rounded-md">
                                        {{ $items->count() }} ITEM(S)
                                    </span>
                                </div>

                                <div class="divide-y divide-gray-100">
                                    @foreach($items as $item)
                                        <div class="p-6 flex items-center gap-6">
                                            <div class="w-20 h-20 bg-gray-50 rounded-xl overflow-hidden border border-gray-100 flex-shrink-0">
                                                {{-- Soporte para múltiples imágenes o imagen única --}}
                                                @php $displayImage = $item->product->images->first() ?? $item->product; @endphp
                                                @if($displayImage->image_path ?? $item->product->image)
                                                    <img src="{{ asset('storage/' . ($displayImage->image_path ?? $item->product->image)) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-gray-900 font-bold text-base truncate">{{ $item->product->name }}</h4>
                                                <div class="flex items-center gap-4 mt-1">
                                                    <p class="text-gray-400 text-sm font-medium">${{ number_format($item->product->price, 2) }} x {{ $item->quantity }}</p>
                                                    <form action="{{ route('cart.destroy', $item) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs text-red-400 font-bold hover:text-red-600 transition flex items-center gap-1">
                                                            Quitar
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="text-right">
                                                <p class="font-bold text-gray-900 text-lg tracking-tight">
                                                    ${{ number_format($item->product->price * $item->quantity, 2) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- DERECHA: RESUMEN Y FORMULARIO DE ENTREGA --}}
                    <div class="w-full lg:w-96 lg:sticky lg:top-8">
                        <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
                            <h3 class="font-bold text-lg text-gray-900 mb-6">Finalizar Pedido</h3>
                            
                            <form action="{{ route('orders.store') }}" method="POST" class="space-y-5">
                                @csrf
                                
                                {{-- Extraemos la tienda del primer producto para validar opciones --}}
                                @php
                                    $sampleStore = $cartItems->first()->product->store;
                                @endphp

                                {{-- Teléfono del Comprador --}}
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tu Teléfono de Contacto</label>
                                    <input type="text" name="contact_phone" 
                                        value="{{ old('contact_phone', auth()->user()->phone ?? '') }}" 
                                        required 
                                        placeholder="Ej: 04148630386" 
                                        class="w-full rounded-xl border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 font-bold text-gray-700">
                                    <p class="text-[10px] text-gray-400 mt-1 italic">El vendedor te contactará a este número.</p>
                                </div>

                                {{-- Método de Entrega Dinámico basado en la configuración de la tienda --}}
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Método de Entrega</label>
                                    <select name="shipping_method" required class="w-full rounded-xl border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 font-bold text-gray-600">
                                        <option value="">Seleccione una opción</option>
                                        
                                        @if($sampleStore->allows_pickup)
                                            <option value="Retiro en Persona" {{ old('shipping_method') == 'Retiro en Persona' ? 'selected' : '' }}>Retiro en Persona / Entrega Personal</option>
                                        @endif
                                        
                                        @if($sampleStore->allows_local_delivery)
                                            <option value="Delivery Local" {{ old('shipping_method') == 'Delivery Local' ? 'selected' : '' }}>Delivery Local (Motorizado)</option>
                                        @endif

                                        @if($sampleStore->allows_national_shipping)
                                            <option value="Envío Nacional" {{ old('shipping_method') == 'Envío Nacional' ? 'selected' : '' }}>Envío Nacional (Encomienda)</option>
                                        @endif
                                    </select>
                                </div>

                                {{-- Dirección --}}
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Dirección de Entrega o Referencia</label>
                                    <textarea name="shipping_address" required rows="2" placeholder="Indica ciudad, zona o punto de encuentro..." 
                                        class="w-full rounded-xl border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50">{{ old('shipping_address') }}</textarea>
                                </div>

                                <div class="border-t border-gray-100 pt-4 mt-4">
                                    <div class="flex justify-between items-end mb-4">
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Global</p>
                                            <p class="text-3xl font-black text-indigo-600 tracking-tighter">
                                                ${{ number_format($cartItems->sum(fn($i) => $i->product->price * $i->quantity), 2) }}
                                            </p>
                                        </div>
                                    </div>

                                    <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold text-sm hover:bg-indigo-600 transition shadow-lg uppercase tracking-widest">
                                        Confirmar y Comprar
                                    </button>
                                </div>
                            </form>
                            
                            <div class="mt-6 flex items-start gap-3 bg-blue-50 p-4 rounded-xl">
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-[11px] leading-relaxed text-blue-700 font-medium">
                                    Nota: Tu pedido se procesará directamente con la tienda. Verás las instrucciones de pago en el siguiente paso.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            @endif
        </div>
    </div>
</x-app-layout>