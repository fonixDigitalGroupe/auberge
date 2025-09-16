<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametressalle extends Model
{
    protected $table = 'parametressalle';

    protected $fillable = [
        'price',
        'price_avance',
        'description',
    ];
}

