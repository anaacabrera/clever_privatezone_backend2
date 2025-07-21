<?php
namespace App\Http\Controllers;

use App\Services\NoticiaService;
use App\Http\Resources\NoticiaResource;
use Illuminate\Http\Request;

class NoticiaController extends Controller
{
    protected $noticiaService;

    public function __construct(NoticiaService $noticiaService)
    {
        $this->noticiaService = $noticiaService;
    }

    // Listar todas las noticaes
    public function index()
    {
        $noticaes = $this->noticiaService->getAllNoticias();
        return view('noticias.index', compact('noticias'));
    }

    // Mostrar detalles de una notica específica
    public function show($id)
    {
        $notica = $this->noticiaService->getNoticiaById($id);
        return new NoticiaResource($notica);
    }

    // Crear una nueva notica
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            // otras validaciones
        ]);

        $notica = $this->noticiaService->createNoticia($validated);

        return response()->json([
            'success' => true,
            'message' => 'Noticia creada exitosamente',
            'notica' => new NoticiaResource($notica),
        ]);
    }

    // Actualizar una notica
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            // otras validaciones
        ]);

        $notica = $this->noticiaService->updateNoticia($id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Noticia actualizada',
            'notica' => new NoticiaResource($notica),
        ]);
    }

    // Eliminar una notica
    public function destroy($id)
    {
        $this->noticiaService->deleteNoticia($id);
        return response()->json([
            'success' => true,
            'message' => 'Noticia eliminada',
        ]);
    }
}
