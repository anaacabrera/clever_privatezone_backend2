<?php
namespace App\Repositories;

use App\Models\Aplicacion;

class AplicacionRepository
{
    public function getAll()
    {
        return Aplicacion::all(); 
    }

    public function getById($id)
    {
        return Aplicacion::find($id);
    }

    public function create(array $data)
    {
        return Aplicacion::create($data);
    }

    public function update($id, array $data)
    {
        $aplicacion = Aplicacion::find($id);
        if ($aplicacion) {
            $aplicacion->update($data);
        }
        return $aplicacion;
    }

    public function delete($id)
    {
        $aplicacion = Aplicacion::find($id);
        if ($aplicacion) {
            $aplicacion->delete();
        }
    }

    public function getNumPuestos($id)
    {
        $aplicacion = Aplicacion::find($id);
        if ($aplicacion) {
            return $aplicacion->numPuestos;
        }
        return null;
    }
}
