<?php

namespace App\Services;

use App\Repositories\FacturaRepository;
use Illuminate\Support\Facades\Storage;
use App\Helpers\FechaHelper;
use App\Http\Resources\FacturaResource;
use App\Models\Usuario;

class FacturaService
{
    protected $facturaRepository;

    public function __construct(FacturaRepository $facturaRepository)
    {
        $this->facturaRepository = $facturaRepository;
    }


    public function createMultiple($files)
    {
        $facturasCreadas = [];
        $errores = [];

        $ruta = 'Biblioteca/facturas';

        if (!is_dir($ruta)) {
            mkdir($ruta, 0775, true);
        }

        foreach ($files as $file) {
            try {
                $originalName = $file->getClientOriginalName();
                $nameParts = pathinfo($originalName, PATHINFO_FILENAME);
                $parts = explode('_', $nameParts);

                if (count($parts) !== 3) {
                    throw new \Exception("Formato de nombre de archivo inválido: {$originalName}");
                }

                $cta_contable = $parts[0];
                $fecha_emision_raw = $parts[1];
                $num = $parts[2];
                $usuario_id = Usuario::where('cta_contable', $cta_contable)->value('id');

                if (!$usuario_id) {
                    throw new \Exception("No se encontró usuario con cta_contable: {$cta_contable}");
                }
                
                $fecha_emision = FechaHelper::normalizarFecha($fecha_emision_raw);
                if (!$fecha_emision) {
                    throw new \Exception("Fecha inválida en el archivo: {$originalName}");
                }

                // Buscar si ya existe la factura por cta_contable y num
                $factura = \App\Models\Factura::where('cta_contable', $cta_contable)
                    ->where('num', $num)
                    ->first();

                if ($factura) {
                    // Actualizar datos y archivo
                    $factura->update([
                        'fecha_emision' => $fecha_emision,
                        'archivo' => $originalName,
                    ]);
                } else {
                    // Crear nueva factura
                    $factura = \App\Models\Factura::create([
                        'usuario_id'    => $usuario_id,
                        'fecha_emision' => $fecha_emision,
                        'num'           => $num,
                        'archivo'       => $originalName,
                    ]);
                }

                // Guardar el archivo (reemplaza si ya existe)
                $file->move($ruta, $originalName);

                $factura->load(['usuario' => function ($q) {
                    $q->select('id', 'nombre');
                }]);

                $facturasCreadas[] = new FacturaResource($factura);
            } catch (\Exception $e) {
                // Capturar el error y continuar con las demás facturas
                $errores[] = [
                    'archivo' => $file->getClientOriginalName(),
                    'error' => $e->getMessage(),
                ];
            }
        }

        return [
            'facturasCreadas' => $facturasCreadas,
            'errores' => $errores,
        ];
    }
}
