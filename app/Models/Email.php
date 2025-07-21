<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Email extends Model
{
    protected $table = 'emails';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}