<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class SupportTicket extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'message',
        'priority',
        'status',
        'assigned_to',
        'user_ip'
    ];

    // El usuario que creó el ticket
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // El empleado asignado
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Los mensajes del ticket (Relación polimórfica)
    public function messages(): MorphMany
    {
        return $this->morphMany(TicketMessage::class, 'messageable');
    }
}