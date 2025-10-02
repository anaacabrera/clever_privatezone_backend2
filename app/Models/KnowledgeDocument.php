<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class KnowledgeDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'software',
        'language',
        'processed_at',
        'embedding',
        'file_size',
        'pages_count',
        'keywords'
    ];

    protected $casts = [
        'embedding' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * Genera el embedding usando OpenAI
     */
    public function generateEmbedding()
    {
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) return null;

        $response = Http::withToken($apiKey)->post('https://api.openai.com/v1/embeddings', [
            'model' => 'text-embedding-3-large',
            'input' => mb_substr($this->content, 0, 20000)
        ]);

        if ($response->successful()) {
            $this->embedding = $response->json()['data'][0]['embedding'] ?? null;
            $this->save();
            return $this->embedding;
        }

        return null;
    }

    /**
     * Búsqueda semántica simple: devuelve documentos más cercanos
     */
    public static function searchRelevant(string $query, int $limit = 10)
    {
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) return collect([]);

        // Generar embedding de la pregunta
        $resp = Http::withToken($apiKey)->post('https://api.openai.com/v1/embeddings', [
            'model' => 'text-embedding-3-large',
            'input' => $query
        ]);

        $queryEmbedding = $resp->json()['data'][0]['embedding'] ?? null;
        if (!$queryEmbedding) return collect([]);

        // 🔥 CAMBIO: Procesar chunks en lotes para evitar out of memory
        $scored = [];
        \App\Models\DocumentChunk::whereNotNull('embedding')
            ->chunk(100, function ($chunks) use ($queryEmbedding, &$scored) {
                foreach ($chunks as $chunk) {
                    $score = self::cosineSimilarity($queryEmbedding, $chunk->embedding);
                    $scored[] = [
                        'chunk' => $chunk,
                        'score' => $score
                    ];
                }
            });

        // Ordenar por relevancia
        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);

        // Tomar los chunks más relevantes
        $topChunks = array_slice($scored, 0, $limit);

        // Devolver chunks + documentos relacionados
        $resultChunks = collect($topChunks)->map(fn($c) => $c['chunk']);
        $docIds = $resultChunks->pluck('knowledge_document_id')->unique()->toArray();

        return [
            'documents' => self::whereIn('id', $docIds)->get(),
            'chunks' => $resultChunks
        ];
    }

    private static function cosineSimilarity(array $vecA, array $vecB)
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;
        $len = min(count($vecA), count($vecB));
        for ($i = 0; $i < $len; $i++) {
            $dot += $vecA[$i] * $vecB[$i];
            $normA += $vecA[$i] ** 2;
            $normB += $vecB[$i] ** 2;
        }
        if ($normA == 0 || $normB == 0) return 0;
        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
