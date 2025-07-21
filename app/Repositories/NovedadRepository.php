<?php
namespace App\Repositories;

use App\Models\Novedad;

class NovedadRepository
{
    public function getAll()
    {
        return Novedad::all(); 
    }

    public function getById($id)
    {
        return Novedad::find($id);
    }

    public function create(array $data)
    {
        return Novedad::create($data);
    }

    public function update($id, array $data)
    {
        $novedad = Novedad::find($id);
        if ($novedad) {
            $novedad->update($data);
        }
        return $novedad;
    }

    public function delete($id)
    {
        $novedad = Novedad::find($id);
        if ($novedad) {
            $novedad->delete();
        }
    }
}
