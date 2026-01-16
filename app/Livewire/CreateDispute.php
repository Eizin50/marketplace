<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Dispute;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class CreateDispute extends Component
{
    use WithFileUploads;

    public Order $order;
    public $reason = '';
    public $description = '';
    public $evidence = []; // Para las fotos/videos

    protected $rules = [
        'reason' => 'required|string',
        'description' => 'required|string|min:20',
        'evidence.*' => 'nullable|image|max:5120', // Máximo 5MB por archivo
    ];

    public function mount(Order $order)
    {
        $this->order = $order;
    }

    public function save()
    {
        $this->validate();

        // 1. CAPTURA FORENSE (Snapshot): Aquí es donde actúas como espía.
        // Guardamos los datos actuales del vendedor y cliente para que no puedan ser alterados.
        $snapshot = [
            'seller' => [
                'store_name' => $this->order->store->name,
                'tax_id' => $this->order->store->tax_id,
                'owner_name' => $this->order->store->user->name,
                'owner_email' => $this->order->store->user->email,
                'current_balance' => $this->order->store->balance,
            ],
            'order' => [
                'total' => $this->order->total_amount,
                'status_at_dispute' => $this->order->status,
                'shipping_address' => $this->order->shipping_address,
            ],
            'timestamp' => now()->toDateTimeString(),
        ];

        // 2. Subir evidencias si existen
        $paths = [];
        foreach ($this->evidence as $file) {
            $paths[] = $file->store('dispute-evidence', 'public');
        }

        // 3. CREAR LA DISPUTA
        $dispute = Dispute::create([
            'order_id' => $this->order->id,
            'complainant_id' => Auth::id(),
            'reason' => $this->reason,
            'description' => $this->description,
            'evidence_files' => $paths,
            'status' => 'pending',
            'snapshot_data' => $snapshot,
            'reporter_ip' => request()->ip(),
            'reporter_user_agent' => request()->userAgent(),
        ]);

        // 4. Cambiar estado de la orden (opcional, para congelar la interacción)
        $this->order->update(['status' => 'disputed']);

        session()->flash('success', 'La disputa ha sido abierta. El administrador revisará las pruebas.');
        return redirect()->route('orders.index');
    }

    public function render()
    {
        return view('livewire.create-dispute');
    }
}