<?php

namespace App\Repositories;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    public function getAll()
    {
        return Usuario::with(Usuario::withRelations())->get();
    }

    public function find($id)
    {
        return Usuario::with(Usuario::withRelations())->findOrFail($id);
    }

    public function create(array $data)
    {
        $usuario = Usuario::create([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'passwd' => Hash::make($data['password']),
            'activo' => $data['estado'],
            'userName' => $data['username'],
            'rol_id' => isset($data['rol']['id']) ? $data['rol']['id'] : null,
            'cta_contable' => $data['cta_contable'],
        ]);

        if (isset($data['aplicaciones'])) {
            $pivotData = [];
            foreach ($data['aplicaciones'] as $app) {
                $pivotData[$app['id']] = [
                    'numPuestos' => $app['numPuestos'],
                    'pred' => $app['pred'] ?? 0
                ];
            }
            $usuario->aplicaciones()->sync($pivotData);
        }

        if (isset($data['grupos'])) {
            $usuario->grupos()->sync($data['grupos']);
        }

        $usuario->load('rol', 'aplicaciones');
        return $usuario;
    }

    public function update($id, array $data)
    {
        $usuario = Usuario::findOrFail($id);

        $updateData = [
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'activo' => $data['estado'],
            'userName' => $data['username'],
            'rol_id' => isset($data['rol']['id']) ? $data['rol']['id'] : null,
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'localidad' => $data['localidad'] ?? null,
            'provincia' => $data['provincia'] ?? null,
            'CIF' => $data['CIF'] ?? null,
            'CP' => $data['CP'] ?? null,
            'paisCompany' => $data['paisCompany'] ?? null,
            'clave_admin' => $data['clave_admin'] ?? null,
        ];
        if (!empty($data['password'])) {
            if ($data['password'] !== $usuario->passwd) {
                $updateData['passwd'] = Hash::make($data['password']);
            }
        }

        if (array_key_exists('cta_contable', $data)) {
            $updateData['cta_contable'] = $data['cta_contable'];
        }

        $usuario->update($updateData);

        if (isset($data['aplicaciones'])) {
            $pivotData = [];
            foreach ($data['aplicaciones'] as $app) {
                $pivotData[$app['id']] = [
                    'numPuestos' => $app['numPuestos'],
                    'pred' => $app['pred'] ?? 0
                ];
            }
            $usuario->aplicaciones()->sync($pivotData);
        }

        if (isset($data['grupos'])) {
            // Extrae solo los IDs de los grupos
            $grupoIds = array_map(fn($g) => is_array($g) && isset($g['id']) ? $g['id'] : $g, $data['grupos']);
            $usuario->grupos()->sync($grupoIds);
        }

        $usuario->load('rol', 'aplicaciones');
        return $usuario;
    }
}
