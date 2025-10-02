<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Models\KnowledgeDocument;
use App\Models\DocumentChunk;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Str;

class SyncAssistantDocs extends Command
{
    protected $signature = 'assistant:sync-docs {--force}';
    protected $description = 'Sincronizar documentos -> chunks -> embeddings (sin Qdrant)';

    private function chunkText(string $text, int $chunkSize = 1000, int $overlap = 200): array {
        $chunks = [];
        $len = mb_strlen($text);
        $pos = 0;
        while ($pos < $len) {
            $chunks[] = trim(mb_substr($text, $pos, $chunkSize));
            $pos += ($chunkSize - $overlap);
        }
        return array_filter($chunks, fn($c) => mb_strlen($c) > 30);
    }

    public function handle()
    {
        $this->info('🔁 Iniciando sync docs -> chunks -> embeddings');

        $dir = storage_path('app/' . env('ASSISTANTS_DOCS_DIR', 'assistants_docs'));
        if (!is_dir($dir)) {
            $this->error("Directorio no encontrado: $dir");
            return 1;
        }

        $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));
        $files = [];

        foreach ($rii as $file) {
            if ($file->isDir()) continue;
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, ['pdf', 'txt', 'md'])) continue;

            $title = pathinfo($file->getFilename(), PATHINFO_FILENAME);

            // Solo agregar si no existe en DB o si se usa --force
            if (!$this->option('force') && KnowledgeDocument::where('title', $title)->exists()) {
                continue;
            }

            $files[] = $file->getPathname();
        }

        if (empty($files)) {
            $this->warn('No hay archivos para indexar');
            return 0;
        }

        $parser = new Parser();
        $openaiKey = env('OPENAI_API_KEY');
        $embedModel = env('OPENAI_EMBEDDING_MODEL', 'text-embedding-3-large');

        if (empty($openaiKey)) {
            $this->error('OPENAI_API_KEY no configurada.');
            return 1;
        }

        foreach ($files as $fp) {
            $filename = basename($fp);
            $title = pathinfo($filename, PATHINFO_FILENAME);

            $this->info("Procesando: $filename");

            try {
                $ext = strtolower(pathinfo($fp, PATHINFO_EXTENSION));
                if ($ext === 'pdf') {
                    $pdf = $parser->parseFile($fp);
                    $text = $pdf->getText();
                    $pagesCount = method_exists($pdf, 'getPages') ? count($pdf->getPages()) : null;
                } else {
                    $text = file_get_contents($fp);
                    $pagesCount = null;
                }
            } catch (\Exception $e) {
                $this->warn("No se pudo extraer texto de $filename: {$e->getMessage()}");
                continue;
            }

            $fileSize = is_readable($fp) ? @filesize($fp) : 0;

            // Extraer category y subcategory de la ruta relativa
            $relativePath = str_replace($dir . DIRECTORY_SEPARATOR, '', $fp);
            $relativePath = str_replace('\\', '/', $relativePath);
            $parts = explode('/', $relativePath);

            $category = $parts[1] ?? 'General';
            $subcategory = $parts[2] ?? null;

            // Crear o actualizar KnowledgeDocument
            $doc = KnowledgeDocument::updateOrCreate(
                ['title' => $title],
                [
                    'category' => $category,
                    'subcategory' => $subcategory,
                    'content' => mb_substr($text, 0, 200000),
                    'keywords' => null,
                    'file_size' => $fileSize ?: 0,
                    'pages_count' => $pagesCount,
                    'language' => 'es',
                    'processed_at' => now(),
                    'embedding' => null,
                    'software' => 'General'
                ]
            );

            // Borrar chunks antiguos si --force
            if ($this->option('force')) {
                DocumentChunk::where('knowledge_document_id', $doc->id)->delete();
            }

            // Generar chunks y embeddings
            $chunks = $this->chunkText($text, 1000, 200);
            $this->info(" -> chunks generados: " . count($chunks));

            $batchSize = 32;
            for ($i = 0; $i < count($chunks); $i += $batchSize) {
                $slice = array_slice($chunks, $i, $batchSize);

                try {
                    $resp = Http::withToken($openaiKey)
                        ->post('https://api.openai.com/v1/embeddings', [
                            'model' => $embedModel,
                            'input' => $slice
                        ]);
                } catch (\Exception $e) {
                    Log::error('Embed batch exception', ['err' => $e->getMessage()]);
                    $this->warn('Error creando embeddings en batch. Saltando lote.');
                    continue;
                }

                if ($resp->failed()) {
                    Log::error('Embed batch failed', ['body' => $resp->body()]);
                    $this->warn('Error creando embeddings en batch. Saltando lote.');
                    continue;
                }

                $resData = $resp->json('data', []);
                foreach ($resData as $idx => $item) {
                    $vector = $item['embedding'] ?? null;
                    $chunkText = $slice[$idx];
                    $chunkId = (string) Str::uuid();

                    DocumentChunk::create([
                        'knowledge_document_id' => $doc->id,
                        'chunk_id' => $chunkId,
                        'text' => $chunkText,
                        'embedding' => $vector
                    ]);
                }
            }

            // Embedding global del documento
            try {
                $docEmbeddingResp = Http::withToken($openaiKey)->post('https://api.openai.com/v1/embeddings', [
                    'model' => $embedModel,
                    'input' => mb_substr($text, 0, 20000),
                ]);
                if ($docEmbeddingResp->successful()) {
                    $doc->embedding = $docEmbeddingResp->json('data.0.embedding');
                    $doc->save();
                }
            } catch (\Exception $e) {
                Log::warning('No se pudo generar embedding global del documento: ' . $e->getMessage());
            }

            $this->info("✅ Indexado: {$title} (Category: $category, Subcategory: $subcategory)");
        }

        $this->info('✅ Sincronización completada');
        return 0;
    }
}
