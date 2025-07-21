<?php
namespace App\Services;

use App\Models\Novedad;
use App\Repositories\NovedadRepository;

class NovedadService
{
    protected $novedadRepository;

    public function __construct(NovedadRepository $novedadRepository)
    {
        $this->novedadRepository = $novedadRepository;
    }

    public function getAllNovedades()
    {
        return $this->novedadRepository->getAll();
    }

    public function getNovedadById($id)
    {
        return $this->novedadRepository->getById($id);
    }

    public function createNovedad(array $data)
    {
        return $this->novedadRepository->create($data);
    }

    public function updateNovedad($id, array $data)
    {
        return $this->novedadRepository->update($id, $data);
    }

    public function deleteNovedad($id)
    {
        $this->novedadRepository->delete($id);
    }
}
