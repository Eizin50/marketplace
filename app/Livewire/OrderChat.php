<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderMessage;
use App\Events\OrderMessageSent;
use App\Events\MessageRead;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class OrderChat extends Component
{
    public Order $order;
    public $message = '';

    public function mount(Order $order)
    {
        $this->order = $order;
        $this->authorizeAccess();
        $this->markAsRead();
    }

    private function authorizeAccess()
    {
        $userId = Auth::id();
        $isBuyer = $this->order->user_id === $userId;
        $isSeller = $this->order->store->user_id === $userId;

        if (!$isBuyer && !$isSeller) {
            abort(403, 'No tienes permiso para acceder a este chat.');
        }
    }

    public function markAsRead()
    {
        $affected = OrderMessage::where('order_id', $this->order->id)
            ->where('user_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($affected > 0) {
            broadcast(new MessageRead($this->order))->toOthers();
        }
    }

    public function sendMessage()
    {
        if (!$this->order->isChatActive()) return;

        $this->validate(['message' => 'required|string|max:1000']);

        $newMessage = OrderMessage::create([
            'order_id' => $this->order->id,
            'user_id'  => Auth::id(),
            'message'  => $this->message,
            'is_read'  => false,
        ]);

        $this->message = '';
        
        broadcast(new OrderMessageSent($newMessage))->toOthers();
        $this->dispatch('message-sent');
    }

    #[On('echo-private:order.{order.id},OrderMessageSent')]
    public function refreshMessages($event)
    {
        $this->markAsRead();
    }

    #[On('echo-private:order.{order.id},MessageRead')]
    public function onMessageRead($event)
    {
        // REPARACIÓN: Esto fuerza a que las tildes cambien a doble check 
        // cuando el otro usuario marca como leído.
        $this->dispatch('$refresh');
    }

    public function render()
    {
        $messages = $this->order->messages()->with('user')->oldest()->get();

        return view('livewire.order-chat', [
            'messages' => $messages
        ])->layout('layouts.app');
    }
}