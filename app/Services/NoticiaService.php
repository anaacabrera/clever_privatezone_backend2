<?php
namespace App\Services;
use App\Repositories\NoticiaRepository;

class NoticiaService
{
    protected $noticiaRepository;

    public function __construct(NoticiaRepository $noticiaRepository)
    {
        $this->noticiaRepository = $noticiaRepository;
    }

    public function getAllNoticias()
    {
        return $this->noticiaRepository->getAll();
    }

    public function getNoticiaById($id)
    {
        return $this->noticiaRepository->getById($id);
    }

    public function createNoticia(array $data)
    {
        return $this->noticiaRepository->create($data);
    }

    public function updateNoticia($id, array $data)
    {
        return $this->noticiaRepository->update($id, $data);
    }

    public function deleteNoticia($id)
    {
        $this->noticiaRepository->delete($id);
    }
}
