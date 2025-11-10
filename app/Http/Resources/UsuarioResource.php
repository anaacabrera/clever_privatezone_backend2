<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class UsuarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = [
            "id" => $this->id,
            "nombre" => $this->nombre,
            "apellido" => $this->apellido,
            "email" => $this->email,
            "username" => $this->userName,
            'password' => $this->passwd,
            'cta_contable' => $this->cta_contable,
            'clave_admin' => $this->clave_admin,
            'rol' => $this->rol ? [
                'id' => $this->rol->id,
                'nombre' => $this->rol->nombre,
            ] : null,
            "fecha" => Carbon::createFromFormat('Y-m-d', $this->createdAtDate)->format('d/m/Y'),
            "estado" => $this->activo,
            "aplicaciones" => $this->aplicaciones->map(function ($app) {
                return [
                    'id' => $app->id,
                    'nombre' => $app->nombre,
                    'clave' => $app->clave,
                    'numPuestos' => $app->pivot->numPuestos,
                    'pred' => $app->pivot->pred,
                ];
            }),
            "grupos" => $this->grupos->map(function ($app) {
                return [
                    'id' => $app->id,
                    'nombre' => $app->nombre,
                ];
            }),
        ];

        // Si el rol es 'User', añade más datos
        if ($this->rol && $this->rol->nombre === 'User') {
            $data['telefono'] = $this->telefono;
            $data['direccion'] = $this->direccion;
            $data['localidad'] = $this->localidad;
            $data['provincia'] = $this->provincia;
            $data['CIF'] = $this->CIF;
            $data['CP'] = $this->CP;
            $data['paisCompany'] = $this->paisCompany;
        }

        return $data;
    }
}
