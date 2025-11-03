<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioDocumentoDescargaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'usuario_id' => $this->usuario_id,
            'documento_id' => $this->documento_id,
            'downloaded_at' => $this->downloaded_at,
            'usuario' => $this->usuario ? [
                'id' => $this->usuario->id,
                'username' => $this->usuario->userName,
            ] : null,
            'documento' => $this->documento ? [
                'id' => $this->documento->id,
                'nombre' => $this->documento->archivo,
            ] : null,
        ];
    }
}
