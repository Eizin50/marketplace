<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl text-gray-800 leading-tight tracking-tighter">
            {{ __('Editar Producto') }}: <span class="text-indigo-600">{{ $product->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Bloque de Errores --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl shadow-sm">
                    <h3 class="text-red-800 font-black uppercase text-sm mb-2 italic">Revisa los datos:</h3>
                    <ul class="list-disc list-inside text-red-600 text-sm font-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-[2.5rem] border border-gray-100">
                {{-- Formulario de Actualización --}}
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Nombre del Producto</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner">
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Precio ($)</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner">
                        </div>
                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Stock Disponible</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Categoría</label>
                        <select name="category_id" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- GESTIÓN DE GALERÍA ACTUAL --}}
                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-4 italic text-indigo-600">Imágenes Guardadas</label>
                        <div class="grid grid-cols-4 gap-4 p-4 bg-gray-50 rounded-[2rem]">
                            {{-- Visualización Imagen Principal --}}
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $product->image) }}" class="aspect-square object-cover rounded-xl shadow-md border-2 border-indigo-400">
                                <span class="absolute -top-2 -left-2 bg-indigo-600 text-white text-[10px] px-2 py-1 rounded-lg font-bold uppercase shadow-lg">Portada</span>
                            </div>
                            
                            {{-- Imágenes Secundarias con botón de eliminar corregido --}}
                            @foreach($product->images as $extra_img)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $extra_img->path) }}" class="aspect-square object-cover rounded-xl shadow-sm grayscale group-hover:grayscale-0 transition-all">
                                    
                                    {{-- Botón Eliminar Individual (Usa un form externo al final del archivo) --}}
                                    <button type="button" onclick="deleteImage({{ $extra_img->id }})" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center shadow-lg hover:bg-red-700">
                                        <span class="font-bold text-xs">×</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- SECCIÓN DE CARGA DE ARCHIVOS --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Cambiar Portada</label>
                            <input type="file" name="main_image" accept="image/*" class="w-full bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-indigo-500 text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700">
                        </div>
                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Añadir a la Galería</label>
                            <input type="file" name="images[]" multiple accept="image/*" class="w-full bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-indigo-500 text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Descripción</label>
                        <textarea name="description" rows="4" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="pt-4 flex gap-4">
                        <a href="{{ route('dashboard') }}" class="w-1/3 bg-gray-100 text-gray-600 text-center py-5 rounded-2xl font-black text-lg hover:bg-gray-200 transition-all uppercase tracking-widest">
                            Volver
                        </a>
                        <button type="submit" class="w-2/3 bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 uppercase tracking-widest">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Formulario Oculto para Eliminar Imágenes de la Galería --}}
    <form id="delete-image-form" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function deleteImage(imageId) {
            if (confirm('¿Estás seguro de que deseas eliminar esta imagen de la galería?')) {
                const form = document.getElementById('delete-image-form');
                // IMPORTANTE: Asegúrate de que esta ruta coincida con la definida en web.php
                form.action = `/product-images/${imageId}`; 
                form.submit();
            }
        }
    </script>
</x-app-layout>