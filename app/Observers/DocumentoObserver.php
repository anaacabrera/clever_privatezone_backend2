<?php
namespace App\Observers;

use App\Models\Documento;
use Illuminate\Support\Facades\File;

class DocumentoObserver
{
    public function deleting(Documento $documento)
    {
        if ($documento->archivo) {
            $ruta = public_path('Biblioteca/documentos/' . $documento->archivo);
            if (File::exists($ruta)) {
                File::delete($ruta);
            }
        }
    }
}