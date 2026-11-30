<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventTicket extends Model
{
    protected $fillable = ['event_id', 'kategori', 'harga'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getHargaFormatAttribute(): string
    {
        return $this->harga == 0 ? 'GRATIS' : 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
