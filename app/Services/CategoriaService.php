<?php

namespace App\Services;

use App\Repositories\CategoriaRepository;

class CategoriaService
{
    protected $categoriasRepository;

    public function __construct(CategoriaRepository $categoriasRepository)
    {
        $this->categoriasRepository = $categoriasRepository;
    }

    // Devuelve todas las categorías raíz con sus subcategorías anidadas
    public function getAllCategorias()
    {
        return $this->categoriasRepository->all();
    }

    // Devuelve una categoría con sus subcategorías anidadas
    public function getCategoriaById($id)
    {
        return $this->categoriasRepository->find($id);
    }

    public function createCategoria($data)
    {
        return $this->categoriasRepository->create($data);
    }

    public function updateCategoria($id, $data)
    {
        return $this->categoriasRepository->update($id, $data);
    }

    public function deleteCategoria($id)
    {
        return $this->categoriasRepository->delete($id);
    }
}