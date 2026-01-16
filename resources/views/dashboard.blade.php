<x-app-layout>
    {{-- Se ha eliminado el slot "header" para quitar la franja blanca con el título --}}

    <div class="pt-6 pb-12 bg-gray-50 min-h-screen"> {{-- Cambiado py-12 por pt-6 para que el banner suba más --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-200">
                <div class="p-8 text-gray-900">
                    
                    @if($store)
                        {{-- NUEVA SECCIÓN: IDENTIDAD CORPORATIVA (BANNER Y LOGO) --}}
                        <div class="relative mb-10 rounded-3xl overflow-hidden border border-gray-100 shadow-sm bg-gray-100 h-48 md:h-64">
                            @if($store->banner)
                                <img src="{{ asset('storage/' . $store->banner) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif

                            {{-- LOGO FLOTANTE --}}
                            <div class="absolute bottom-4 left-6 flex items-end gap-4">
                                <div class="w-20 h-20 md:w-28 md:h-28 bg-white p-1 rounded-2xl shadow-xl border-2 border-white">
                                    @if($store->logo)
                                        <img src="{{ asset('storage/' . $store->logo) }}" class="w-full h-full object-cover rounded-xl">
                                    @else
                                        <div class="w-full h-full bg-gray-50 rounded-xl flex items-center justify-center text-indigo-200 font-black text-2xl uppercase">
                                            {{ substr($store->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-2 bg-white/90 backdrop-blur-sm px-4 py-1.5 rounded-full shadow-sm border border-white">
                                    <p class="text-xs font-black text-gray-800 uppercase tracking-widest">{{ $store->name }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- SECCIÓN DE ACCIONES RÁPIDAS --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
                            <a href="{{ route('stores.edit') }}" class="flex items-center gap-4 p-5 bg-indigo-50 rounded-2xl border border-indigo-100 hover:bg-indigo-100 transition group">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-indigo-600 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block font-bold text-indigo-900 text-sm tracking-tight">Configuración de Tienda</span>
                                    <span class="block text-[11px] text-indigo-500 font-medium">Gestionar logo, banner, RIF y envíos</span>
                                </div>
                            </a>

                            <a href="{{ route('welcome') }}" class="flex items-center gap-4 p-5 bg-emerald-50 rounded-2xl border border-emerald-100 hover:bg-emerald-100 transition group">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-emerald-600 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block font-bold text-emerald-900 text-sm tracking-tight">Ver Marketplace</span>
                                    <span class="block text-[11px] text-emerald-500 font-medium">Ir a la página principal</span>
                                </div>
                            </a>
                        </div>

                        {{-- LISTADO DE PRODUCTOS --}}
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">Mis Productos</h3>
                            <a href="{{ route('products.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gray-900 text-white text-xs font-bold rounded-xl hover:bg-gray-800 transition shadow-lg uppercase tracking-widest">+ Nuevo Producto</a>
                        </div>

                        <div class="overflow-hidden border border-gray-100 rounded-2xl mb-12">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">ID</th>
                                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Producto</th>
                                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Descripción</th>
                                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Precio</th>
                                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Stock</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @forelse($products as $product)
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <td class="px-6 py-4 whitespace-nowrap text-[10px] font-bold text-gray-400 uppercase">
                                                #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center gap-4">
                                                    @if($product->image)
                                                        <img src="{{ asset('storage/' . $product->image) }}" class="w-14 h-14 rounded-xl object-cover shadow-sm border border-gray-100">
                                                    @else
                                                        <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                        </div>
                                                    @endif
                                                    <span class="font-bold text-gray-700 text-sm">{{ $product->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-xs text-gray-500 max-w-xs overflow-hidden">
                                                <p class="truncate">{{ $product->description }}</p>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-indigo-600 font-black text-sm">
                                                ${{ number_format($product->price, 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $stockColor = $product->stock <= 5 ? 'text-red-600 bg-red-50' : 'text-emerald-600 bg-emerald-50';
                                                @endphp
                                                <span class="px-3 py-1 rounded-full text-xs font-black {{ $stockColor }}">
                                                    {{ $product->stock }} unidades
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex items-center justify-end gap-3">
                                                    <a href="{{ route('products.edit', $product) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-900 transition">Editar</a>
                                                    
                                                    {{-- BOTÓN ELIMINAR AÑADIDO --}}
                                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-900 transition">
                                                            Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400 text-xs">No hay productos.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- SECCIÓN DE VENTAS (CHATS) --}}
                        <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">Ventas Pendientes de Entrega</h3>
                        <div class="grid grid-cols-1 gap-4">
                            @forelse(\App\Models\Order::whereHas('store', function($q) { $q->where('user_id', Auth::id()); })->where('status', '!=', 'completed')->get() as $sale)
                                <div class="bg-white border-2 border-indigo-100 rounded-3xl p-5 flex items-center justify-between shadow-sm">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center font-black">#</div>
                                        <div>
                                            <p class="text-[10px] font-black text-gray-400 uppercase">Orden #{{ $sale->id }}</p>
                                            <h4 class="text-sm font-bold text-gray-900">Cliente: {{ $sale->user->name }}</h4>
                                        </div>
                                    </div>
                                    <a href="{{ route('orders.chat', $sale->id) }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg">Entrar al Chat</a>
                                </div>
                            @empty
                                <div class="text-center py-10 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-100 text-gray-400 text-[10px] font-black uppercase">No tienes ventas activas</div>
                            @endforelse
                        </div>

                    @else
                        <div class="text-center py-12">
                            <div class="mb-6 inline-flex w-20 h-20 bg-green-50 text-green-500 items-center justify-center rounded-full text-4xl">🏪</div>
                            <h3 class="text-2xl font-black text-gray-900 mb-2">¡Comienza a vender hoy!</h3>
                            <a href="{{ route('stores.create') }}" class="inline-flex items-center px-10 py-4 bg-green-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl">Configurar mi Tienda</a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>