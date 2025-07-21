<?php
namespace App\Services;
use App\Repositories\AplicacionRepository;

class AplicacionService
{
    protected $aplicacionRepository;

    public function __construct(AplicacionRepository $aplicacionRepository)
    {
        $this->aplicacionRepository = $aplicacionRepository;
    }

    public function getAllAplicaciones()
    {
        return $this->aplicacionRepository->getAll();
    }

    public function getAplicacionById($id)
    {
        return $this->aplicacionRepository->getById($id);
    }

    public function createAplicacion(array $data)
    {
        return $this->aplicacionRepository->create($data);
    }

    public function updateAplicacion($id, array $data)
    {
        return $this->aplicacionRepository->update($id, $data);
    }

    public function deleteAplicacion($id)
    {
        $this->aplicacionRepository->delete($id);
    }
}
