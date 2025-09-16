<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
       protected $fillable = [
        'room_title',
        'image',
        'description',
        'price',
        'old_price',
        'air_conditioner_price',
        'climatiseur_supplement',
        'ventilateur_price',
        'ventilateur_supplement',
        'wifi',
        'room_type',
        'supplement_base',
    ];
  public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }


  


}


   

