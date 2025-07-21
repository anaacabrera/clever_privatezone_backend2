<?php

namespace App\Http\Controllers;

use App\Http\Resources\VideoResource;
use Illuminate\Http\Request;
use App\Services\VideoService;
use Illuminate\Support\Facades\Log;

class VideoController extends Controller
{
    protected $videoService;

    public function __construct(VideoService $videoService)
    {
        $this->videoService = $videoService;
    }

    public function index()
    {
        $videos = $this->videoService->getAllVideos();
        return response()->json($videos);
    }

    public function show($id)
    {
        $video = $this->videoService->getVideoById($id);
        return response()->json($video);
    }

    public function store(Request $request)
    {
        Log::info('Datos recibidos en el servidor:', $request->all());
        $data = $request->all();
        $video = $this->videoService->createVideo($data);

        return response()->json([
            'success' => true,
            'message' => 'Video creado exitosamente',
            'data' => new VideoResource($video),
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $video = $this->videoService->updateVideo($id, $data);

        return response()->json($video);
    }

    public function destroy($id)
    {
        $this->videoService->deleteVideo($id);
        return response()->json(['message' => 'Video eliminado']);
    }
}
