<?php
namespace App\Observers;

use App\Models\Video;
use Illuminate\Support\Facades\File;

class VideoObserver
{
    public function deleting(Video $video)
    {
        if ($video->archivo) {
            $ruta = public_path('Biblioteca/videos/' . $video->archivo);
            if (File::exists($ruta)) {
                File::delete($ruta);
            }
        }
    }
}