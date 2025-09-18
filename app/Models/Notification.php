<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'action_url',
        'is_read',
        'data',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vérifier si la notification est lue
     */
    public function isRead(): bool
    {
        return $this->is_read;
    }

    /**
     * Marquer comme lue
     */
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Obtenir l'icône selon le type
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'prescription' => '💊',
            'medical_record' => '📋',
            'appointment' => '📅',
            default => '🔔'
        };
    }

    /**
     * Obtenir la classe CSS selon le type
     */
    public function getTypeClassAttribute(): string
    {
        return match($this->type) {
            'prescription' => 'prescription',
            'medical_record' => 'medical-record',
            'appointment' => 'appointment',
            default => 'default'
        };
    }
}
