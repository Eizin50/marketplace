<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clicker | Tu Tienda Online</title>
    {{-- Importamos una fuente de caligrafía moderna --}}
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-caligrafia {
            font-family: 'Dancing Script', cursive;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-20 items-center">
            <div class="flex-shrink-0">
                <a href="/" class="text-3xl font-black text-indigo-600 tracking-tighter hover:text-indigo-700 transition">
                    Click<span class="text-gray-900">ER</span>
                </a>
            </div>

            <div class="hidden md:flex flex-1 justify-center px-10">
                <form action="{{ route('welcome') }}" method="GET" class="relative w-full max-w-lg">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        class="w-full bg-gray-100 border-none rounded-2xl py-2.5 px-5 pl-12 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner" 
                        placeholder="¿Qué estás buscando hoy?"
                    >
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <button type="submit" class="absolute left-4 top-3 text-gray-400 hover:text-indigo-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-6">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Mi Panel</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Entrar</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">Crear cuenta</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="relative bg-indigo-900 py-16 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 text-center text-white">
            <span class="inline-block bg-indigo-500 text-xs font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">Nueva Colección 2026</span>
            <h2 class="text-4xl md:text-5xl font-black mb-4 tracking-tight">Compra lo mejor de la <br> comunidad local.</h2>
            
            <p class="text-white text-base max-w-2xl mx-auto mb-8 font-medium">
                Encuentra productos únicos y apoya a emprendedores de 
                <span class="font-caligrafia text-3xl inline-flex ml-2 items-center">
                    <span class="text-yellow-400">Ven</span><span class="text-blue-400">ezu</span><span class="text-red-500">ela</span>
                </span>.
            </p>

            <a href="#productos" class="bg-white text-indigo-900 px-8 py-3.5 rounded-2xl font-black hover:bg-gray-100 transition shadow-xl inline-block">Ver Productos</a>
        </div>
    </header>

    <div class="bg-white border-b border-gray-100 shadow-sm sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-8 py-4 overflow-x-auto no-scrollbar">
                <a href="{{ route('welcome') }}" class="flex items-center space-x-2 text-sm font-bold {{ !request('category') ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-500 hover:text-indigo-600' }} pb-1 flex-shrink-0 transition">
                    <span>Todas</span>
                </a>
                
                @foreach($categories as $category)
                    <a href="{{ route('welcome', ['category' => $category->id]) }}" 
                       class="text-sm font-medium {{ request('category') == $category->id ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-500 hover:text-indigo-600' }} pb-1 flex-shrink-0 transition">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <main id="productos" class="max-w-7xl mx-auto py-12 px-4">
        
        @if(request('search') || request('category'))
            <div class="mb-8 flex items-center justify-between bg-white p-5 rounded-[2rem] border border-gray-100 shadow-sm">
                <p class="text-base font-medium text-gray-600">
                    @if(request('search'))
                        Resultados para: <span class="text-indigo-600 font-black">"{{ request('search') }}"</span>
                    @endif
                    @if(request('category'))
                        @php $currentCat = $categories->where('id', request('category'))->first(); @endphp
                        {{ request('search') ? ' en ' : 'Categoría: ' }} <span class="text-indigo-600 font-black">{{ $currentCat->name ?? 'Seleccionada' }}</span>
                    @endif
                </p>
                <a href="{{ route('welcome') }}" class="text-xs font-bold text-gray-400 hover:text-red-500 transition uppercase tracking-tighter">Limpiar filtros ×</a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="group bg-white rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100 overflow-hidden flex flex-col h-full relative">
                    
                    <a href="{{ route('products.show', $product) }}" class="flex flex-col h-full">
                        <div class="relative h-60 bg-gray-50 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-100 text-gray-300 font-bold uppercase text-[10px]">Sin imagen</div>
                            @endif
                            <div class="absolute inset-0 bg-indigo-600 opacity-0 group-hover:opacity-5 transition-opacity duration-500"></div>
                        </div>

                        <div class="p-5 flex flex-col flex-grow">
                            <span class="text-[9px] font-black text-indigo-500 uppercase tracking-widest mb-1">{{ $product->category->name ?? 'General' }}</span>
                            <h4 class="text-lg font-bold text-gray-900 leading-tight mb-1 group-hover:text-indigo-600 transition-colors line-clamp-1">{{ $product->name }}</h4>
                            <p class="text-gray-500 text-xs line-clamp-2 mb-4 font-medium leading-relaxed">{{ $product->description }}</p>
                            
                            <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                                <div class="flex-grow">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xl font-black text-gray-900">${{ number_format($product->price, 2) }}</span>
                                        
                                        {{-- INSIGNIA DINÁMICA: Ubicada a la derecha del precio --}}
                                        @php $storeBadge = $product->store->badge; @endphp
                                        @if($storeBadge)
                                            <img src="{{ asset('storage/' . $storeBadge->image_path) }}" 
                                                 class="h-10 w-auto object-contain drop-shadow-sm transition-transform group-hover:scale-110" 
                                                 title="Vendedor: {{ $storeBadge->name }}"
                                                 alt="Insignia {{ $storeBadge->name }}">
                                        @endif
                                    </div>
                                    
                                    <div class="mt-1 space-y-0.5">
                                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">
                                            Por: <span class="text-indigo-600 font-black">{{ $product->store->name ?? 'Tienda' }}</span>
                                        </p>
                                        
                                        @php
                                            $totalCount = $product->store->reviews->count();
                                            $ratingRealista = $product->store->rating_realista;
                                        @endphp

                                        <div class="flex items-center gap-1">
                                            @if($totalCount > 0)
                                                <span class="text-[10px] text-amber-500 font-black">★ {{ number_format($ratingRealista, 1) }}</span>
                                                <span class="text-[9px] text-gray-400 font-medium">({{ $totalCount }})</span>
                                            @else
                                                <span class="text-[8px] text-green-600 font-bold uppercase tracking-widest">Nuevo Vendedor</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="ml-4 w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center text-gray-300 group-hover:bg-indigo-600 group-hover:text-white transition-all transform group-hover:scale-110">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="text-5xl mb-4">🔍</div>
                    <h3 class="text-xl font-black text-gray-900">No encontramos lo que buscas</h3>
                    <p class="text-gray-500 text-sm font-medium">Intenta con otros términos.</p>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-10">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400 text-xs font-medium">© 2026 Clicker Venezuela. Tu éxito es el nuestro.</p>
        </div>
    </footer>

</body>
</html>