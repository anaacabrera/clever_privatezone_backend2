<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KnowledgeDocument;
use App\Models\ChatConversation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AssistantController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $userQuestion = $request->input('message');
        $userId = auth()->id() ?? null;

        $startTime = microtime(true);

        // Recuperar últimos N mensajes del usuario para contexto (por ejemplo, 10)
        $recentMessages = ChatConversation::getRecentForUser($userId, 10);

        // Formatear historial para enviar al modelo
        $chatHistory = [];
        foreach ($recentMessages as $msg) {
            $role = $msg->user_id === $userId ? 'user' : 'assistant';
            $chatHistory[] = [
                'role' => $role,
                'content' => $msg->answer ?? $msg->question
            ];
        }

        // 1️⃣ Buscar documentos relevantes
        $searchResult = KnowledgeDocument::searchRelevant($userQuestion, 10);
        $relevantDocs = $searchResult['documents'];
        $relevantChunks = $searchResult['chunks'];

        $contextText = $relevantChunks
            ->map(fn($chunk) => mb_substr($chunk->text, 0, 2000))
            ->implode("\n\n");

        $systemPrompt = "Eres CleverAssistance, asistente IA de CleverBusiness.\n"
            . "Responde siempre en español usando solo la información de los documentos o chunks proporcionados.\n"
            . "Usa el historial de la conversación para comprender a qué se refiere el usuario cuando hace preguntas relacionadas, incluso si usa pronombres o menciona algo de manera implícita.\n"
            . "Si la pregunta no está relacionada con la web o los aplicativos de CleverBusiness, responde solo 'No tengo información sobre X'.\n"
            . "Si la pregunta es sobre la web o aplicativos pero la documentación no cubre completamente la consulta, indica que no tienes información completa y sugiere contactar con soporte.\n"
            // . "\n**FORMATO OBLIGATORIO**: TODAS tus respuestas DEBEN estar estructuradas con HTML:\n"
            // . "- Usa <strong> para texto importante o títulos\n"
            // . "- Usa <ul> y <li> para listas de pasos o elementos\n"
            // . "- Usa <br> para saltos de línea cuando sea necesario\n"
            // . "- Usa <p> para párrafos\n"
            // . "- NUNCA respondas solo texto plano, SIEMPRE incluye etiquetas HTML\n"
            . "\nSi la pregunta es sobre la web o aplicativos de CleverBusiness, incluso si la solución propuesta previamente no ha funcionado, proporciona:\n"
            // . "- Explicaciones claras y estructuradas con HTML\n"
            . "- Posibles alternativas o pasos siguientes basados en la documentación usando <ul><li>\n"
            . "- Indica que, si el problema persiste, contacte con soporte técnico\n";

        if (!empty($contextText)) {
            $systemPrompt .= "\nDocumentos:\n" . $contextText;
        }

        // Construir mensajes para OpenAI
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt]
        ];

        foreach ($chatHistory as $m) {
            $messages[] = ['role' => $m['role'], 'content' => $m['content']];
        }

        // $messages[] = ['role' => 'user', 'content' => $userQuestion];

        $messages[] = [
            'role' => 'user',
            'content' => [
                [
                    'type' => 'input_text',
                    'text' => "Por favor, genera una respuesta estructurada en JSON con esta estructura: 
            {
                'introduction': 'texto introductorio',
                'steps': [
                    {'title': 'Título del paso', 'description': 'Descripción del paso'}
                ],
                'summary': 'Resumen final'
            }. 
            La respuesta debe basarse en esta pregunta: \"$userQuestion\" y usando el contexto previo."
                ]
            ]
        ];

        try {
            // $openaiKey = env('OPENAI_API_KEY');
            // $response = Http::withToken($openaiKey)->post('https://api.openai.com/v1/chat/completions', [
            //     'model' => 'gpt-4o-mini',
            //     'temperature' => 0.1,
            //     'messages' => $messages,
            //     'max_tokens' => 1000,
            //     'response_format' => [
            //         'type' => 'json_schema',
            //         'json_schema' => [
            //             'name' => 'AssistantHTMLResponse',
            //             'strict' => true,
            //             'schema' => [
            //                 'type' => 'object',
            //                 'properties' => [
            //                     'introduction' => ['type' => 'string'],
            //                     'steps' => [
            //                         'type' => 'array',
            //                         'items' => [
            //                             'type' => 'object',
            //                             'properties' => [
            //                                 'title' => ['type' => 'string'],
            //                                 'description' => ['type' => 'string']
            //                             ],
            //                             'required' => ['title', 'description'],
            //                             'additionalProperties' => false
            //                         ]
            //                     ],
            //                     'summary' => ['type' => 'string']
            //                 ],
            //                 'required' => ['introduction', 'steps', 'summary'],
            //                 'additionalProperties' => false
            //             ]
            //         ]
            //     ]
            // ]);

            $openaiKey = env('OPENAI_API_KEY');
            $response = Http::withToken($openaiKey)->post('https://api.openai.com/v1/responses', [
                'model' => 'gpt-4o-mini',
                'temperature' => 0.1,
                'max_output_tokens' => 800,
                'input' => $messages
            ]);

            $data = $response->json();

            $outputText = $data['output'][0]['content'][0]['text'] ?? null;

            if ($outputText) {
                $outputText = trim(preg_replace('/^```json\s*|\s*```$/', '', $outputText));
                $parsed = json_decode($outputText, true); // convertir JSON a array
            } else {
                $parsed = [];
            }


            $assistantHtml = '';
            if (!empty($parsed['introduction'])) {
                $assistantHtml .= "<p>" . nl2br(htmlspecialchars($parsed['introduction'], ENT_QUOTES, 'UTF-8')) . "</p>";
            }

            if (!empty($parsed['steps'])) {
                $assistantHtml .= "<ol>";
                foreach ($parsed['steps'] as $step) {
                    $title = htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8');
                    $desc  = nl2br(htmlspecialchars($step['description'], ENT_QUOTES, 'UTF-8'));
                    $assistantHtml .= "<li><strong>$title:</strong><br>$desc</li>";
                }
                $assistantHtml .= "</ol>";
            }

            if (!empty($parsed['summary'])) {
                $assistantHtml .= "<p>" . nl2br(htmlspecialchars($parsed['summary'], ENT_QUOTES, 'UTF-8')) . "</p>";
            }

            // fallback
            if (empty($assistantHtml)) {
                $assistantHtml = "<p>Ha habido un error al procesar tu solicitud.</p>";
            }

            // Caso 1: pregunta irrelevante
            if (
                stripos($assistantHtml, 'No tengo información sobre') !== false &&
                !preg_match('/contactar.*soporte/i', $assistantHtml)
            ) {
                $confidence = 0.8;
            }
            // Caso 2: pregunta relevante pero documentación incompleta
            elseif (preg_match('/contactar.*soporte/i', $assistantHtml)) {
                $confidence = 0.2;
            }
            // Caso 3: respuesta válida
            else {
                $confidence = 0.8;
            }

            // Guardar conversación en DB
            ChatConversation::create([
                'user_id' => $userId,
                'question' => $userQuestion,
                'answer' => $assistantHtml,
                'relevant_documents' => $relevantDocs->pluck('title')->toArray(),
                'confidence' => $confidence,
                'response_time_ms' => round((microtime(true) - $startTime) * 1000)
            ]);

            return response()->json([
                'response' => $assistantHtml,
                'confidence' => $confidence,
                'documents' => $relevantDocs->pluck('title')
            ]);
        } catch (\Exception $e) {
            Log::error('Assistant error', ['msg' => $e->getMessage()]);
            return response()->json([
                'response' => 'Error técnico. Contacta con soporte.',
                'confidence' => 0.1
            ]);
        }
    }
}
