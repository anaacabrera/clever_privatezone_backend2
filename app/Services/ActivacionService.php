<?php

namespace App\Services;

use App\Helpers\EncryptionHelper;
use App\Models\Aplicacion;
use App\Repositories\ActivacionRepository;
use App\Repositories\AplicacionRepository;

class ActivacionService
{
    protected $activacionRepository;
    protected $aplicacionRepository;

    public function __construct(ActivacionRepository $activacionRepository, AplicacionRepository $aplicacionRepository)
    {
        $this->activacionRepository = $activacionRepository;
        $this->aplicacionRepository = $aplicacionRepository;
    }

    public function getAllActivaciones()
    {
        return $this->activacionRepository->getAll();
    }

    public function getActivacionById($id)
    {
        return $this->activacionRepository->getById($id);
    }

    public function createActivacion(array $data)
    {
        $data['usuario_id'] = auth()->id();
        if (isset($data['estado']) && $data['estado'] == 1) {
            $data['activacionKey'] = EncryptionHelper::encrypt($data['idInstalacion'], $data['aplicacion_id']);
        }

        return $this->activacionRepository->create($data);
    }

    public function updateActivacion($id, array $data)
    {
        return $this->activacionRepository->update($id, $data);
    }

    public function deleteActivacion($id)
    {
        $this->activacionRepository->delete($id);
    }

    public function getActivacionesCountByUserAndApp($userId, $appId)
    {
        return $this->activacionRepository->getActivacionesCountByUserAndApp($userId, $appId);
    }


    public function regenerar($activacion)
    {
        $aplicacion = $this->aplicacionRepository->getById($activacion->aplicacion_id);
        $userId = $activacion->usuario_id;
        $usuario = \App\Models\Usuario::find($userId);
        $aplicacionPivot = $usuario->aplicaciones()->where('aplicacion_id', $aplicacion->id)->first();
        $numPuestos = $aplicacionPivot ? $aplicacionPivot->pivot->numPuestos : 0;
        $activacionesCount = $this->getActivacionesCountByUserAndApp($userId, $aplicacion->id);
        if ($activacionesCount >= $numPuestos) {
            return [
                'success' => false,
                'message' => 'Límite de activaciones alcanzado para esta aplicación. Modica el número de puestos en la aplicación para el usuario.',
                'status' => 403
            ];
        }
        $nuevoKey = EncryptionHelper::encrypt($activacion->idInstalacion, $activacion->aplicacion_id);
        $activacion->activacionKey = $nuevoKey;
        $activacion->estado = 1;
        $activacion->save();

        return [
            'success' => true,
            'message' => 'Clave de activación regenerada correctamente',
            'data' => $activacion,
            'status' => 200
        ];
    }
}
