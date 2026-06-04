<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'category',
        'priority',
        'message',
        'status',
        'admin_reply',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'low'    => 'success',
            'medium' => 'warning',
            'high'   => 'danger',
            'urgent' => 'danger',
            default  => 'secondary',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'open'        => 'info',
            'in_progress' => 'warning',
            'resolved'    => 'success',
            default       => 'secondary',
        };
    }
}
