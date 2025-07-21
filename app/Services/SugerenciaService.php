<?php

namespace App\Services;

use App\Repositories\SugerenciaRepository;
use Illuminate\Support\Facades\Mail;
use App\Mail\NuevaSugerenciaEmail;

class SugerenciaService
{
    protected $sugerenciaRepository;

    public function __construct(SugerenciaRepository $sugerenciaRepository)
    {
        $this->sugerenciaRepository = $sugerenciaRepository;
    }

    public function createSugerencia(array $data)
    {
        $sugerencia = $this->sugerenciaRepository->create($data);

        return $sugerencia;
    }

    public function votar($sugerenciaId, $userId, $votado)
    {
        return $this->sugerenciaRepository->votar($sugerenciaId, $userId, $votado);
    }
}
