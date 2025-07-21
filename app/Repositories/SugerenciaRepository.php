<?php

namespace App\Repositories;

use App\Models\Sugerencia;

class SugerenciaRepository
{

    public function create(array $data)
    {
        return Sugerencia::create($data);
    }

    public function votar($sugerenciaId, $userId, $votado)
    {
        $sugerencia = Sugerencia::findOrFail($sugerenciaId);

        if ($votado) {
            if (!$sugerencia->votantes()->where('usuario_id', $userId)->exists()) {
                $sugerencia->votantes()->attach($userId);
            }
        } else {
            $sugerencia->votantes()->detach($userId);
        }

        return $sugerencia->load('votantes');
    }
}