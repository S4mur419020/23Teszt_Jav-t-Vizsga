<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teszt extends Model
{
    /** @use HasFactory<\Database\Factories\TesztFactory> */
    use HasFactory;
    protected $table='teszts';

    public function kategoria(){
        return $this->belongsTo(Kategoria::class, 'kategoriaId');
    }
}
