<?php

namespace App\Events;

use App\Models\Dispute;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DisputeUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $dispute;

    public function __construct(Dispute $dispute)
    {
        $this->dispute = $dispute;
    }

    public function broadcastOn(): array
    {
        // Canal privado basado en el ID de la disputa
        return [
            new PrivateChannel('disputes.' . $this->dispute->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->dispute->id,
            'status' => $this->dispute->status,
            'evidence_files' => $this->dispute->evidence_files,
            'chat_history' => $this->dispute->chat_history,
        ];
    }
}