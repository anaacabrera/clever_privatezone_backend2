<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\KnowledgeDocument;
use Illuminate\Support\Facades\File;

class UpdateDocsCategory extends Command
{
    protected $signature = 'assistant:update-docs-category';
    protected $description = 'Actualiza category y subcategory de documentos existentes según la carpeta';

    public function handle()
    {
        $baseDir = storage_path('app/' . env('ASSISTANTS_DOCS_DIR', 'assistants_docs'));

        if (!File::exists($baseDir)) {
            $this->error("La carpeta $baseDir no existe.");
            return 1;
        }

        $files = [];
        $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($baseDir));
        foreach ($rii as $file) {
            if ($file->isDir()) continue;
            $ext = strtolower($file->getExtension());
            if (in_array($ext, ['pdf', 'txt', 'md'])) {
                $files[$file->getFilename()] = $file->getPathname();
            }
        }

        $this->info("📄 Documentos a actualizar: " . count($files));

        foreach ($files as $filename => $fp) {
            // Obtener ruta relativa a 'assistants_docs'
            $relativePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $fp);

            // Normalizar separadores de carpeta (Windows vs Linux)
            $relativePath = str_replace('\\', '/', $relativePath);

            $parts = explode('/', $relativePath);

            // Ajusta los índices según tu estructura: 
            // Ej: /ChatBot/Normativas/NIAS 200... -> category = Normativas, subcategory = NIAS 200...
            $category = $parts[1] ?? 'General';
            $subcategory = $parts[2] ?? null;

            $doc = KnowledgeDocument::where('title', pathinfo($filename, PATHINFO_FILENAME))->first();

            if ($doc) {
                $doc->category = $category;
                $doc->subcategory = $subcategory;
                $doc->save();
                $this->info("✅ {$doc->title} -> Category: $category, Subcategory: $subcategory");
            } else {
                $this->warn("⚠ Documento no encontrado en DB: $filename");
            }
        }

        $this->info("✅ Actualización completada");
        return 0;
    }
}
