<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-tight">
            {{ __('Configurar Mi Tienda') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200">
                <div class="p-8">
                    <header class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900">Información del Negocio</h3>
                        <p class="text-sm text-gray-500">Define cómo se verá tu tienda ante los clientes y cómo coordinarás los pagos.</p>
                    </header>

                    <form method="POST" action="{{ route('stores.store') }}">
                        @csrf
                        
                        {{-- Nombre de la Tienda --}}
                        <div class="mb-6">
                            <label for="name" class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-2">
                                Nombre de la Tienda
                            </label>
                            <input type="text" name="name" id="name" 
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-700 font-medium" 
                                placeholder="Ej: Fitness Pro Market"
                                required value="{{ old('name') }}" />
                            @error('name')
                                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-6">
                            <label for="description" class="block font-bold text-xs text-gray-700 uppercase tracking-widest mb-2">
                                Descripción de la Tienda
                            </label>
                            <textarea name="description" id="description" rows="3" 
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-700"
                                placeholder="Cuéntale a tus clientes qué ofreces...">{{ old('description') }}</textarea>
                        </div>

                        {{-- NUEVO: Instrucciones de Pago --}}
                        <div class="mb-8 p-6 bg-indigo-50/50 rounded-2xl border border-indigo-100">
                            <label for="payment_instructions" class="flex items-center gap-2 font-bold text-xs text-indigo-700 uppercase tracking-widest mb-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Instrucciones de Pago y Contacto
                            </label>
                            <textarea name="payment_instructions" id="payment_instructions" rows="4" 
                                class="w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-700 text-sm placeholder-gray-400"
                                placeholder="Ejemplo: Acepto transferencia bancaria. Una vez confirmes el pedido, envíame el comprobante al WhatsApp +56 9 1234 5678 para coordinar el envío."
                                required>{{ old('payment_instructions') }}</textarea>
                            <p class="mt-3 text-[11px] text-indigo-400 font-medium leading-tight">
                                <strong>Importante:</strong> Este mensaje se mostrará al comprador al finalizar su pedido para que sepa cómo pagarte.
                            </p>
                        </div>

                        <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                            <button type="submit" class="w-full sm:w-auto bg-gray-900 text-white px-8 py-3 rounded-xl font-bold text-sm hover:bg-indigo-600 transition-all shadow-lg shadow-gray-200 uppercase tracking-widest">
                                Crear Tienda
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>