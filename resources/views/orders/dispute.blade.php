<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-2 h-6 bg-red-600 rounded-full"></div>
            <h2 class="font-black text-xl text-gray-800 leading-tight uppercase tracking-tighter">
                Centro de Reportes Críticos
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase">Orden a Reportar</p>
                    <h4 class="text-lg font-bold text-gray-900">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h4>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-black text-gray-400 uppercase">Vendedor</p>
                    <h4 class="text-sm font-bold text-indigo-600">{{ $order->store->name }}</h4>
                </div>
                <div class="text-right border-l pl-6 border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase">Total Transacción</p>
                    <h4 class="text-lg font-black text-gray-900">${{ number_format($order->total_amount, 2) }}</h4>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-100">
                <div class="p-10 bg-gradient-to-br from-red-600 to-red-700 text-white relative">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45l8.27 14.3H3.73L12 5.45zM11 16h2v2h-2v-2zm0-7h2v5h-2V9z"/></svg>
                    </div>
                    
                    <h3 class="text-3xl font-black uppercase tracking-tighter leading-none">Abrir Disputa Formal</h3>
                    <p class="text-[11px] font-bold opacity-90 uppercase tracking-[0.2em] mt-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-white rounded-full animate-ping"></span>
                        Protocolo de Mediación Activado
                    </p>
                </div>

                <form action="{{ route('orders.dispute.store', $order) }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
                    @csrf
                    
                    <div class="group">
                        <label class="block text-[11px] font-black text-gray-500 uppercase tracking-widest mb-3 ml-1">Motivo Principal del Conflicto</label>
                        <div class="relative">
                            <select name="reason" class="w-full bg-gray-50 border-2 border-gray-50 rounded-2xl py-4 px-5 text-sm font-bold focus:ring-red-500 focus:border-red-500 transition appearance-none group-hover:bg-white" required>
                                <option value="">Seleccione una categoría de problema...</option>
                                <option value="item_not_received">📦 No he recibido mi pedido (Logística)</option>
                                <option value="item_not_as_described">⚠️ Producto diferente/dañado (Calidad)</option>
                                <option value="seller_unresponsive">🔇 El vendedor no responde (Comunicación)</option>
                                <option value="fraud_suspicion">🛡️ Sospecha de fraude o estafa (Seguridad)</option>
                                <option value="other">📑 Otro motivo técnico</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-500 uppercase tracking-widest mb-3 ml-1">Declaración de los Hechos</label>
                        <textarea name="description" rows="5" 
                            class="w-full bg-gray-50 border-2 border-gray-50 rounded-[2rem] p-6 text-sm font-medium focus:ring-red-500 focus:border-red-500 transition placeholder-gray-300 shadow-inner" 
                            placeholder="Describa cronológicamente qué sucedió..." 
                            required minlength="10"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-500 uppercase tracking-widest mb-3 ml-1">Evidencias Fotográficas (Opcional)</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-100 border-dashed rounded-[2rem] cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-tighter">Click para adjuntar capturas de pantalla o fotos</p>
                                </div>
                                <input type="file" name="evidence_files[]" class="hidden" multiple accept="image/*" />
                            </label>
                        </div>
                    </div>

                    <div class="bg-red-50 rounded-2xl p-6 border border-red-100">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center text-red-600 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h5 class="text-xs font-black text-red-900 uppercase">Aviso de Auditoría Forense</h5>
                                <p class="text-[10px] text-red-700 font-bold leading-relaxed mt-1">
                                    Al enviar este formulario, el sistema guardará un "Snapshot" del estado de la tienda e IP. Esta evidencia es inalterable.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 flex items-center justify-between gap-6">
                        <a href="{{ route('orders.index') }}" class="text-[11px] font-black uppercase text-gray-400 hover:text-red-600 transition tracking-widest">
                            ← Cancelar
                        </a>
                        <button type="submit" class="flex-1 bg-red-600 text-white py-5 rounded-[1.5rem] text-xs font-black uppercase tracking-[0.2em] hover:bg-black transition shadow-xl shadow-red-100 transform hover:-translate-y-1">
                            Certificar y Enviar Reporte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>