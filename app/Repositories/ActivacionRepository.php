<?php
namespace App\Repositories;

use App\Models\Activacion;

class ActivacionRepository
{
    public function getAll()
    {
        return Activacion::all(); 
    }

    public function getById($id)
    {
        return Activacion::find($id);
    }

    public function create(array $data)
    {
        return Activacion::create($data);
    }

    public function update($id, array $data)
    {
        $activacion = Activacion::find($id);
        if ($activacion) {
            $activacion->update($data);
        }
        return $activacion;
    }

    public function delete($id)
    {
        $activacion = Activacion::find($id);
        if ($activacion) {
            $activacion->delete();
        }
    }

    public function getActivacionesCountByUserAndApp($userId, $appId)
    {
        return Activacion::where('usuario_id', $userId)
            ->where('aplicacion_id', $appId)
            ->where('estado', 1)
            ->count();
    }

}
