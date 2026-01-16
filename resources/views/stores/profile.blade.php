<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- CABECERA DE TIENDA --}}
            <div class="relative bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
                <div class="h-48 md:h-64 bg-gray-200">
                    @if($store->banner)
                        <img src="{{ asset('storage/' . $store->banner) }}" class="w-full h-full object-cover" alt="Banner de {{ $store->name }}">
                    @else
                        <div class="w-full h-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white font-bold opacity-20 text-4xl">BIENVENIDOS</span>
                        </div>
                    @endif
                </div>

                <div class="relative px-6 pb-6">
                    <div class="flex flex-col md:flex-row items-center md:items-end -mt-16 md:space-x-6">
                        <div class="relative h-32 w-32 rounded-2xl border-4 border-white overflow-hidden bg-white shadow-lg">
                            @if($store->logo)
                                <img src="{{ asset('storage/' . $store->logo) }}" class="w-full h-full object-cover" alt="Logo {{ $store->name }}">
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                    <span class="text-gray-400 text-xs font-bold">SIN LOGO</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 md:mt-0 flex-1 text-center md:text-left">
                            <h1 class="text-3xl font-black text-gray-900">{{ $store->name }}</h1>
                            <p class="text-gray-500 text-sm mt-1">{{ $store->description ?? 'Bienvenidos a nuestra tienda oficial.' }}</p>
                        </div>

                        {{-- LÓGICA DE REPUTACIÓN E INSIGNIA JUNTO A ESTRELLAS --}}
                        <div class="mt-6 md:mt-0 flex items-center space-x-4 bg-gray-50 px-6 py-3 rounded-2xl border border-gray-100">
                            
                            {{-- Bloque de Insignia y Estrellas --}}
                            <div class="flex items-center space-x-3">
                                {{-- INSIGNIA DE MÉRITO --}}
                                @if($store->badge)
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('storage/' . $store->badge->image_path) }}" 
                                             alt="{{ $store->badge->name }}" 
                                             title="Vendedor nivel {{ ucfirst($store->badge->name) }}"
                                             class="h-10 w-auto">
                                    </div>
                                @endif

                                <div class="text-center">
                                    <div class="flex items-center text-yellow-400 justify-center">
                                        @php
                                            $ratingRealista = $store->rating_realista;
                                        @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= round($ratingRealista) ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-[10px] font-black uppercase text-gray-400 mt-1">Reputación ({{ number_format($ratingRealista, 1) }})</p>
                                </div>
                            </div>

                            <div class="h-8 w-px bg-gray-200"></div>
                            
                            {{-- Bloque de Ventas --}}
                            <div class="text-center">
                                <span class="text-lg font-black text-gray-900">{{ $store->reviews->count() }}</span>
                                <p class="text-[10px] font-black uppercase text-gray-400 mt-1">Ventas/Reviews</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex flex-wrap gap-4 border-t border-gray-50 pt-4 text-xs font-bold text-gray-500 uppercase tracking-widest">
                        @if($store->tax_id)
                            <span class="bg-gray-100 px-3 py-1 rounded-full text-gray-600">RIF: {{ $store->tax_id }}</span>
                        @endif
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full uppercase font-black italic">Tienda Verificada</span>
                    </div>
                </div>
            </div>

            <div class="mb-6 flex items-center justify-between px-2">
                <h2 class="text-xl font-black text-gray-900 uppercase tracking-tighter italic">Todos los productos</h2>
                <span class="text-sm text-gray-400 font-bold uppercase">{{ $store->products->count() }} artículos</span>
            </div>

            {{-- GRILLA DE PRODUCTOS --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($store->products as $product)
                    <div class="group bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
                        <div class="relative aspect-square overflow-hidden bg-gray-50">
                            
                            @php
                                $finalPath = null;
                                if(!empty($product->image)) {
                                    $finalPath = $product->image;
                                } 
                                elseif($product->images && $product->images->isNotEmpty()) {
                                    $finalPath = $product->images->first()->image_path ?? $product->images->first()->path;
                                }
                            @endphp

                            @if($finalPath)
                                <img src="{{ asset('storage/' . $finalPath) }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                     onerror="this.src='{{ asset('images/placeholder.png') }}';">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gray-100 text-gray-300">
                                    <svg class="w-8 h-8 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.587-1.587a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-[10px] font-black uppercase mt-2">Sin Imagen</span>
                                </div>
                            @endif
                            
                            {{-- Badge de Precio y Stock --}}
                            <div class="absolute top-3 right-3 flex flex-col items-end gap-2 transition-opacity duration-300 group-hover:opacity-0 pointer-events-none">
                                <div class="bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm border border-gray-100/50">
                                    <span class="text-indigo-600 font-black text-sm">${{ number_format($product->price, 2) }}</span>
                                </div>
                                @if(isset($product->stock))
                                    <div class="{{ $product->stock > 0 ? 'bg-green-500/90' : 'bg-red-500/90' }} backdrop-blur-sm px-2 py-0.5 rounded-lg shadow-sm">
                                        <span class="text-white font-bold text-[10px] uppercase tracking-tighter">Quedan: {{ $product->stock }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-4 flex flex-col flex-grow">
                            <h3 class="text-sm font-bold text-gray-800 line-clamp-1 group-hover:text-indigo-600 transition-colors">
                                {{ $product->name }}
                            </h3>

                            <p class="text-xs text-gray-500 mt-1 line-clamp-2 h-8 leading-relaxed">
                                {{ $product->short_description ?? $product->description ?? 'Sin descripción disponible.' }}
                            </p>
                            
                            <div class="mt-4">
                                <a href="{{ route('products.show', $product->id) }}" 
                                   class="block w-full bg-gray-900 text-white text-center py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-colors">
                                    Ver Detalle
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-3xl shadow-sm border border-dashed border-gray-200">
                        <p class="text-gray-400 font-bold uppercase tracking-widest">Esta tienda no tiene productos publicados.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>