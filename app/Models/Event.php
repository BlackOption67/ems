<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'kode', 'nama', 'program_studi_id', 'deskripsi', 'narasumber', 'venue',
        'alamat_venue', 'ketentuan_venue', 'tanggal_mulai', 'tanggal_selesai',
        'batas_daftar', 'batas_bayar', 'kuota', 'banner', 'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'batas_daftar' => 'date',
        'batas_bayar' => 'date',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(EventTicket::class)->orderBy('id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Jumlah kursi yang terpakai (pendaftaran yang tidak ditolak). */
    public function terisi(): int
    {
        return $this->registrations()->where('status', '!=', 'ditolak')->count();
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terisi());
    }

    public function pendaftaranDibuka(): bool
    {
        return $this->status === 'publish'
            && today()->lte($this->batas_daftar)
            && $this->sisaKuota() > 0;
    }

    public function bannerUrl(): ?string
    {
        return $this->banner ? asset('storage/'.$this->banner) : null;
    }
}
