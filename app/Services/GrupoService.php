<?php
namespace App\Services;
use App\Repositories\GrupoRepository;

class GrupoService
{
    protected $grupoRepository;

    public function __construct(GrupoRepository $grupoRepository)
    {
        $this->grupoRepository = $grupoRepository;
    }

    public function getAllGrupos()
    {
        return $this->grupoRepository->getAll();
    }

    public function getGrupoById($id)
    {
        return $this->grupoRepository->getById($id);
    }

    public function createGrupo(array $data)
    {
        return $this->grupoRepository->create($data);
    }

    public function updateGrupo($id, array $data)
    {
        return $this->grupoRepository->update($id, $data);
    }

    public function deleteGrupo($id)
    {
        $this->grupoRepository->delete($id);
    }

    public function getGruposByAplicaciones($apps) 
    {
        $this->grupoRepository->getGruposByAplicaciones($apps);
    }
}
