<div class="bg-white p-6 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold mb-4">Reportar un problema con la orden #{{ $order->id }}</h2>
    
    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Motivo del reclamo</label>
            <select wire:model="reason" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Seleccione una razón</option>
                <option value="not_received">No he recibido el producto</option>
                <option value="different_product">El producto es diferente a lo descrito</option>
                <option value="damaged">El producto llegó dañado</option>
                <option value="scam">Sospecha de fraude</option>
            </select>
            @error('reason') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Descripción detallada</label>
            <textarea wire:model="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Explique lo sucedido con detalle para el mediador..."></textarea>
            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Evidencias (Fotos/Capturas)</label>
            <input type="file" wire:model="evidence" multiple class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            <div wire:loading wire:target="evidence" class="text-sm text-gray-500 mt-1">Subiendo archivos...</div>
            @error('evidence.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 transition duration-150">
                Abrir Disputa Formal
            </button>
        </div>
    </form>
</div>