<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'complainant_id',
        'reason',
        'description',
        'evidence_files',
        'status',
        'snapshot_data',
        'reporter_ip',
        'reporter_user_agent',
        'moderator_id',
        'admin_notes',
        'verdict',
        'chat_history' // <--- AÑADIDO: Para guardar mensajes sin romper nada
    ];

    protected $casts = [
        'evidence_files' => 'array',
        'snapshot_data' => 'array',
        'chat_history' => 'array', // <--- AÑADIDO: Para que Laravel lo maneje como lista
    ];

    /**
     * TRADUCCIÓN DE SLUGS
     * Al usar $dispute->reason_text obtendrás el texto amigable.
     */
    public function getReasonTextAttribute()
    {
        $reasons = [
            'item_not_received'     => 'No recibió el producto',
            'item_not_as_described' => 'Producto no coincide con la descripción',
            'damaged_item'          => 'El producto llegó dañado',
            'fake_product'          => 'Producto falsificado',
            'other'                 => 'Otro motivo'
        ];

        // Retorna la traducción o el slug original si no existe en la lista
        return $reasons[$this->reason] ?? $this->reason;
    }

    // Relación con la orden en conflicto
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // El cliente que reporta
    public function complainant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'complainant_id');
    }

    // El mediador (tú)
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    // Chat de la disputa (incluye internos y externos)
    public function messages(): MorphMany
    {
        return $this->morphMany(TicketMessage::class, 'messageable');
    }
}