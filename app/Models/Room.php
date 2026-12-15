<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'kode_kamar',
        'nama',
        'lokasi',
        'harga',
        'status',
        'foto',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBookings(): HasMany
    {
        return $this->bookings()->active();
    }

    public function displayStatus(): string
    {
        if ($this->status !== 'tersedia') {
            return $this->status;
        }

        $bookings = $this->relationLoaded('activeBookings')
            ? $this->activeBookings
            : $this->activeBookings()->get(['id', 'room_id', 'status']);

        if ($bookings->contains('status', 'approved')) {
            return 'terisi';
        }

        return $bookings->isNotEmpty() ? 'sedang_dipesan' : $this->status;
    }
}
