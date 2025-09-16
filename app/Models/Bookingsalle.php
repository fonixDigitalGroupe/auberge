<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookingsalle extends Model
{

   
protected $table = 'bookingsalle';


    
protected $fillable = [
    'salle_id',
    'name',
    'email',
    'phone',
    'date',
    'periode',
    'cni',
    'Structure',
    'description',
    'Total',
    'date_paiement',
];


    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}


