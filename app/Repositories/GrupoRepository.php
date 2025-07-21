<?php
namespace App\Repositories;

use App\Models\Grupo;

class GrupoRepository
{
    public function getAll()
    {
        return Grupo::all(); 
    }

    public function getById($id)
    {
        return Grupo::find($id);
    }

    public function create(array $data)
    {
        return Grupo::create($data);
    }

    public function update($id, array $data)
    {
        $grupo = Grupo::find($id);
        if ($grupo) {
            $grupo->update($data);
        }
        return $grupo;
    }

    public function delete($id)
    {
        $grupo = Grupo::find($id);
        if ($grupo) {
            $grupo->delete();
        }
    }

    public function getGruposByAplicaciones($appIds) {
        return Grupo::whereIn('aplicacion_id', $appIds)->get();
    }
}
