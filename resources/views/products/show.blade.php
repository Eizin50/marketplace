<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl text-gray-800 leading-tight tracking-tighter">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Mensajes de Alerta --}}
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-500 text-white rounded-2xl shadow-lg font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-[2.5rem] border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 p-10">
                    
                    {{-- SECCIÓN DE IMÁGENES --}}
                    <div class="space-y-6">
                        <div class="relative group">
                            <div class="aspect-square bg-gray-50 rounded-[2rem] overflow-hidden border border-gray-100">
                                @if($product->image)
                                    <img id="mainImage" 
                                         src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover transition-transform duration-700">
                                @else
                                    <div class="flex items-center justify-center h-full bg-gray-100 text-gray-300 font-bold uppercase">
                                        Sin imagen disponible
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($product->images->count() > 0)
                            <div class="grid grid-cols-4 gap-4">
                                <div class="aspect-square rounded-2xl overflow-hidden border-2 border-indigo-500 cursor-pointer thumbnail-container shadow-sm" 
                                     onclick="changeImage('{{ asset('storage/' . $product->image) }}', this)">
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                                </div>
                                
                                @foreach($product->images as $extraImage)
                                    <div class="aspect-square rounded-2xl overflow-hidden border border-gray-100 hover:border-indigo-300 transition cursor-pointer thumbnail-container" 
                                         onclick="changeImage('{{ asset('storage/' . $extraImage->path) }}', this)">
                                        <img src="{{ asset('storage/' . $extraImage->path) }}" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- SECCIÓN DE DETALLES --}}
                    <div class="flex flex-col">
                        <div class="mb-6">
                            <span class="inline-block bg-indigo-50 text-indigo-600 text-xs font-black px-4 py-1.5 rounded-full uppercase tracking-widest mb-4">
                                {{ $product->category->name ?? 'General' }}
                            </span>
                            <h1 class="text-4xl font-black text-gray-900 mb-2 leading-tight">{{ $product->name }}</h1>
                            
                            {{-- LÓGICA DE ESTRELLAS CORREGIDA: Usando reputación realista de la tienda --}}
                            @php
                                $totalReviewsStore = $product->store->reviews->count();
                                $ratingRealista = $product->store->rating_realista;
                            @endphp

                            <div class="flex items-center gap-2 mb-4">
                                <div class="flex text-amber-400 text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= round($ratingRealista) ? '⭐' : '☆' }}
                                    @endfor
                                </div>
                                <span class="text-xs font-bold text-gray-400">({{ $totalReviewsStore }} reseñas de la tienda)</span>
                            </div>
                            
                            {{-- MODIFICACIÓN: Enlace al perfil de la tienda --}}
                            <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">
                                Vendedor: 
                                <a href="{{ route('stores.profile', $product->store->slug) }}" class="text-indigo-600 hover:text-indigo-800 transition-colors underline decoration-2 underline-offset-4">
                                    {{ $product->store->name }}
                                </a>
                            </p>
                        </div>

                        <div class="mb-8">
                            <span class="text-5xl font-black text-gray-900">${{ number_format($product->price, 2) }}</span>
                            @if($product->stock > 0)
                                <p class="text-green-500 text-sm font-bold mt-2 flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    {{ $product->stock }} unidades disponibles
                                </p>
                            @else
                                <p class="text-red-500 text-sm font-bold mt-2">Agotado temporalmente</p>
                            @endif
                        </div>

                        <div class="prose prose-indigo mb-10 text-gray-500 leading-relaxed font-medium">
                            {{ $product->description }}
                        </div>

                        {{-- LÓGICA DEL BOTÓN DEL CARRITO --}}
                        <div class="mt-auto space-y-4">
                            @auth
                                @if(Auth::id() === $product->store->user_id)
                                    <div class="w-full bg-gray-100 text-gray-400 py-5 rounded-2xl font-black text-lg text-center border-2 border-dashed border-gray-200 uppercase tracking-widest">
                                        Este producto es tuyo
                                    </div>
                                @else
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 uppercase tracking-widest">
                                            Añadir al Carrito
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg text-center hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 uppercase tracking-widest">
                                    Inicia sesión para comprar
                                </a>
                            @endauth

                            <a href="/" class="block text-center text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                                Volver a la tienda
                            </a>
                        </div>
                    </div>
                </div>

                {{-- SECCIÓN DE RESEÑAS --}}
                <div class="border-t border-gray-50 bg-gray-50/50 p-10">
                    <div class="max-w-4xl">
                        <h3 class="text-2xl font-black text-gray-900 mb-8 tracking-tighter italic">Experiencias de la comunidad</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @forelse($product->reviews as $review)
                                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white text-xs font-black">
                                                {{ strtoupper(substr($review->user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-gray-900 leading-none">{{ $review->user->name }}</p>
                                                <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">{{ $review->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="flex text-[10px] bg-indigo-50 px-2 py-1 rounded-full">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="{{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}">⭐</span>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-gray-500 text-sm leading-relaxed font-medium italic">
                                        "{{ $review->comment }}"
                                    </p>
                                </div>
                            @empty
                                <div class="col-span-full py-12 text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                        <span class="text-2xl">✨</span>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Aún no hay reseñas, ¡estrena este producto!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function changeImage(src, element) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.thumbnail-container').forEach(el => {
                el.classList.remove('border-2', 'border-indigo-500');
                el.classList.add('border', 'border-gray-100');
            });
            element.classList.remove('border', 'border-gray-100');
            element.classList.add('border-2', 'border-indigo-500');
        }
    </script>
</x-app-layout>