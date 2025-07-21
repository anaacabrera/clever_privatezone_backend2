<?php

namespace App\Repositories;

use App\Models\Categoria;

class CategoriaRepository
{
    public function all()
    {
        // Devuelve todas las categorías raíz con subcategorías anidadas y videos
        return Categoria::with([
            'videos', // videos de la categoría principal
            'subcategorias.videos', // videos de las subcategorías
            'subcategorias.subcategorias.videos' // videos de sub-subcategorías (opcional, si tienes más niveles)
        ])
            ->whereNull('padre_id')
            ->get();
    }
    public function find($id)
    {
        // Devuelve una categoría con sus subcategorías anidadas
        return Categoria::with('subcategorias.subcategorias')->findOrFail($id);
    }

    public function create($data)
    {
        return Categoria::create([
            'nombre' => $data['nombre'],
            'padre_id' => $data['padre_id'] ?? null,
        ]);
    }

    public function update($id, $data)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->update([
            'nombre' => $data['nombre'],
            'padre_id' => $data['padre_id'] ?? null,
        ]);
        return $categoria;
    }

    public function delete($id)
    {
        $categoria = Categoria::findOrFail($id);
        return $categoria->delete();
    }
}
