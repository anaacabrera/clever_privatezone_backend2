<?php

namespace App\Http\Controllers;

use App\Services\FacturaService;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    protected $facturaService;

    public function __construct(FacturaService $facturaService)
    {
        $this->facturaService = $facturaService;
    }

    public function storeMultiple(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|mimes:pdf,jpg,png|max:20480', // ajusta los tipos y tamaño según tu necesidad
        ]);

        $files = $request->file('files');

         $result = $this->facturaService->createMultiple($files);

        return response()->json([
            'success' => true,
            'message' => 'backendMessages.success_upload_invoices',
            'data' => $result['facturasCreadas'],
            'errores' => $result['errores']
        ]);
    }
}
