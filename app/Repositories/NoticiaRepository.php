<?php
namespace App\Repositories;

use App\Models\Noticia;

class NoticiaRepository
{
    public function getAll()
    {
        return Noticia::all(); 
    }

    public function getById($id)
    {
        return Noticia::find($id);
    }

    public function create(array $data)
    {
        return Noticia::create($data);
    }

    public function update($id, array $data)
    {
        $noticia = Noticia::find($id);
        if ($noticia) {
            $noticia->update($data);
        }
        return $noticia;
    }

    public function delete($id)
    {
        $noticia = Noticia::find($id);
        if ($noticia) {
            $noticia->delete();
        }
    }
}
