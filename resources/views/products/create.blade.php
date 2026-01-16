<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl text-gray-800 leading-tight tracking-tighter">
            {{ __('Publicar Nuevo Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 1. BLOQUE DE ERRORES: Muestra errores de validación (como el de AVIF o pesos) --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl shadow-sm">
                    <h3 class="text-red-800 font-black uppercase text-sm mb-2 italic">¡Atención! Revisa lo siguiente:</h3>
                    <ul class="list-disc list-inside text-red-600 text-sm font-bold">
                        @foreach ($errors->all() as $error)
                            {{-- Aquí verás "El campo imágenes.0 debe ser una imagen" si no reconoce el AVIF --}}
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-[2.5rem] border border-gray-100">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Nombre del Producto</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner" placeholder="Ej. Audífonos Bluetooth Pro">
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Precio ($)</label>
                            <input type="number" name="price" value="{{ old('price') }}" step="0.01" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner" placeholder="0.00">
                        </div>
                        <div>
                            <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Stock Disponible</label>
                            <input type="number" name="stock" value="{{ old('stock') }}" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner" placeholder="10">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Categoría</label>
                        <select name="category_id" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner">
                            <option value="">Selecciona una categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Imágenes del Producto (Acepta AVIF, WEBP, JPG, PNG)</label>
                        {{-- CORRECCIÓN: Agregado image/avif al accept y manteniendo el array images[] --}}
                        <input type="file" name="images[]" id="images" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/avif" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="mt-2 text-xs text-gray-400 font-medium italic">Puedes seleccionar varias imágenes a la vez, incluyendo formato AVIF.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-widest mb-2">Descripción</label>
                        <textarea name="description" rows="4" required class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-indigo-500 transition-all shadow-inner" placeholder="Describe los detalles de tu producto...">{{ old('description') }}</textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 uppercase tracking-widest">
                            Publicar Producto ahora
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>