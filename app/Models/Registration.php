<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    public const STATUS = ['menunggu', 'dikonfirmasi', 'ditolak'];

    protected $fillable = [
        'kode', 'user_id', 'event_id', 'event_ticket_id', 'kategori', 'total_biaya', 'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(EventTicket::class, 'event_ticket_id');
    }

    public function getTotalFormatAttribute(): string
    {
        return $this->total_biaya == 0 ? 'GRATIS' : 'Rp '.number_format($this->total_biaya, 0, ',', '.');
    }
}
