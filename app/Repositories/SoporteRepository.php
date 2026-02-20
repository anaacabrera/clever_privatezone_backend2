<?php

namespace App\Repositories;

use App\Models\Soporte;

class SoporteRepository
{
    public function getAll()
    {
        return Soporte::all(); // Aquí puedes agregar filtros o paginación si es necesario
    }

    public function getById($id)
    {
        return Soporte::find($id);
    }

    public function create(array $data)
    {
        return Soporte::create($data); // Asegúrate de que los campos sean mass-assignable
    }

    public function update($id, array $data)
    {
        $ticket = Soporte::find($id);
        if ($ticket) {
            $ticket->update($data);
        }
        return $ticket;
    }

    public function delete($id)
    {
        $ticket = Soporte::find($id);
        if ($ticket) {
            $ticket->delete();
        }
    }

    public function cerrarAnterioresAFecha($fecha)
    {
        // Se asume que la columna de fecha es createdAtDate y que el estado cerrado es 0
        return \App\Models\Soporte::where('createdAtDate', '<', $fecha)
            ->update(['estado' => 0]);
    }
}
