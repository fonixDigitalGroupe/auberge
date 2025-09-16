<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{   protected $fillable = [
        'description',
        'price',
        'avance_price',
        'nom',
       
    ];
    public function bookingsalle()
{
    return $this->hasMany(Bookingsalle::class);
}

}
