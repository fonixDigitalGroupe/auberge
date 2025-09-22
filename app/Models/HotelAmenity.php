<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class HotelAmenity extends Model
{
    protected $fillable = [
        'name',
        'icon',
    ];

    /**
     * Relation avec les chambres qui possèdent cet équipement
     */
    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'room_amenities')
            ->withTimestamps();
    }
}
