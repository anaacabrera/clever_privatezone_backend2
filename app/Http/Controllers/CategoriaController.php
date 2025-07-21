<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CategoriaService;
use App\Http\Resources\CategoriaResource;

class CategoriaController extends Controller
{
    protected $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public function index()
    {
        $categorias = $this->categoriaService->getAllCategorias();
        return response()->json(
            CategoriaResource::collection($categorias)->resolve()
        );
    }

    public function show($id)
    {
        $categoria = $this->categoriaService->getCategoriaById($id);
        return new CategoriaResource($categoria);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'padre_id' => 'nullable|exists:categorias,id',
        ]);
        $categoria = $this->categoriaService->createCategoria($data);

        return new CategoriaResource($categoria);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'padre_id' => 'nullable|exists:categorias,id',
        ]);

        $categoria = $this->categoriaService->updateCategoria($id, $data);

        return new CategoriaResource($categoria);
    }

    public function destroy($id)
    {
        $this->categoriaService->deleteCategoria($id);
        return response()->json(['message' => 'Categoria eliminada']);
    }
}
