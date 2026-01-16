<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-tight">
            {{ __('Configuración de mi Tienda') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Mensajes de Éxito --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('stores.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- SECCIÓN: IDENTIDAD VISUAL (BANNER Y LOGO) --}}
                        <div class="mb-10">
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest border-b pb-2 mb-6">Identidad de Marca</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                {{-- Subir Banner --}}
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Banner de la Tienda (Recomendado: 1200x400px)</label>
                                    <div class="relative group h-40 bg-gray-100 rounded-2xl overflow-hidden border-2 border-dashed border-gray-200">
                                        @if($store->banner)
                                            <img src="{{ asset('storage/' . $store->banner) }}" class="w-full h-full object-cover">
                                        @endif
                                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                            <input type="file" name="banner" class="absolute inset-0 opacity-0 cursor-pointer">
                                            <span class="text-white text-xs font-bold uppercase tracking-widest">Cambiar Banner</span>
                                        </div>
                                    </div>
                                    @error('banner') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                {{-- Subir Logo --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Logo</label>
                                    <div class="relative group w-40 h-40 mx-auto bg-gray-100 rounded-2xl overflow-hidden border-2 border-dashed border-gray-200">
                                        @if($store->logo)
                                            <img src="{{ asset('storage/' . $store->logo) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="flex items-center justify-center h-full text-gray-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            </div>
                                        @endif
                                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                            <input type="file" name="logo" class="absolute inset-0 opacity-0 cursor-pointer">
                                            <span class="text-white text-[10px] font-bold uppercase tracking-widest">Subir</span>
                                        </div>
                                    </div>
                                    @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Columna Izquierda: Información Básica --}}
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest border-b pb-2 mb-4">Datos Legales y Públicos</h3>
                                    
                                    {{-- Nombre de la Tienda --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nombre de la Tienda</label>
                                        <input type="text" name="name" value="{{ old('name', $store->name) }}" 
                                            class="w-full rounded-2xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 font-bold text-gray-700" required>
                                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- RIF / TAX ID --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">RIF / Identificación Fiscal</label>
                                        <input type="text" name="tax_id" value="{{ old('tax_id', $store->tax_id) }}" 
                                            class="w-full rounded-2xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 font-bold text-gray-700" 
                                            placeholder="Ej: J-12345678-9">
                                        @error('tax_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Teléfono de Contacto --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Teléfono (WhatsApp)</label>
                                        <input type="text" name="phone" value="{{ old('phone', $store->phone) }}" 
                                            class="w-full rounded-2xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 font-bold text-gray-700">
                                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Descripción --}}
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Descripción Corta</label>
                                        <textarea name="description" rows="3" 
                                            class="w-full rounded-2xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 text-gray-600 text-sm"
                                            placeholder="Describe tu negocio...">{{ old('description', $store->description) }}</textarea>
                                    </div>
                                </div>

                                {{-- SECCIÓN: LOGÍSTICA --}}
                                <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100">
                                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                                        Logística de Entrega
                                    </h3>
                                    <div class="space-y-3">
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="allows_pickup" value="1" {{ old('allows_pickup', $store->allows_pickup) ? 'checked' : '' }} class="rounded-lg border-gray-300 text-indigo-600 focus:ring-indigo-500 h-5 w-5">
                                            <span class="text-sm text-gray-600 font-medium group-hover:text-indigo-600 transition">Retiro en Persona / Tienda Física</span>
                                        </label>
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="allows_local_delivery" value="1" {{ old('allows_local_delivery', $store->allows_local_delivery) ? 'checked' : '' }} class="rounded-lg border-gray-300 text-indigo-600 focus:ring-indigo-500 h-5 w-5">
                                            <span class="text-sm text-gray-600 font-medium group-hover:text-indigo-600 transition">Delivery Express Local</span>
                                        </label>
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="allows_national_shipping" value="1" {{ old('allows_national_shipping', $store->allows_national_shipping) ? 'checked' : '' }} class="rounded-lg border-gray-300 text-indigo-600 focus:ring-indigo-500 h-5 w-5">
                                            <span class="text-sm text-gray-600 font-medium group-hover:text-indigo-600 transition">Envíos Nacionales</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- Columna Derecha: Métodos de Pago --}}
                            <div class="bg-indigo-50 p-6 rounded-3xl border border-indigo-100 flex flex-col">
                                <h3 class="text-sm font-black text-indigo-700 uppercase tracking-widest border-b border-indigo-200 pb-2 mb-4 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    Configurar Pagos
                                </h3>
                                <textarea name="payment_instructions" rows="14" 
                                    class="flex-1 w-full rounded-2xl border-none shadow-inner focus:ring-2 focus:ring-indigo-500 text-sm text-gray-700 placeholder-indigo-300 mb-4"
                                    placeholder="Indica tus datos bancarios, Zelle, Pago Móvil, etc.">{{ old('payment_instructions', $store->payment_instructions) }}</textarea>
                                <div class="bg-white/60 p-3 rounded-xl">
                                    <p class="text-[11px] text-indigo-600 leading-tight font-semibold">
                                        💡 Los clientes verán estas instrucciones antes de finalizar la compra.
                                    </p>
                                </div>
                                @error('payment_instructions') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100 flex justify-between items-center">
                            <p class="text-[10px] text-gray-400 font-black uppercase tracking-tighter">ID Tienda: #{{ str_pad($store->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <button type="submit" class="bg-indigo-600 text-white px-10 py-3 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-900 transition shadow-lg shadow-indigo-100">
                                Guardar y Actualizar Perfil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>