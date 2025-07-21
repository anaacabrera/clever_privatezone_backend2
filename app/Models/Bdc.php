<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bdc extends Model
{
    protected $table = 'bdc';
    use HasFactory;

    public function aplicacion()
    {
        return $this->belongsToMany(Aplicacion::class);
    }
}
