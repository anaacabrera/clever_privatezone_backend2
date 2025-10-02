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
            . "Usa ejemplos prácticos y estructura las respuestas con HTML (usa <strong>, <ul>, <li>, <br>, etc.) para que sean claras y fáciles de leer.\n"
            . "Si la pregunta es sobre la web o aplicativos de CleverBusiness, incluso si la solución propuesta previamente no ha funcionado, proporciona:\n"
            . "- Explicaciones claras y estructuradas\n"
            . "- Posibles alternativas o pasos siguientes basados en la documentación\n"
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

        $messages[] = ['role' => 'user', 'content' => $userQuestion];

        try {
            $openaiKey = env('OPENAI_API_KEY');
            $response = Http::withToken($openaiKey)->post('https://api.openai.com/v1/responses', [
                'model' => 'gpt-4o',
                'temperature' => 0.1,
                'max_output_tokens' => 800,
                'input' => $messages
            ]);

            $data = $response->json();
            $assistantText = $data['output'][0]['content'][0]['text'] ?? "No tengo información sobre ese tema.";

            // Caso 1: pregunta irrelevante
            if (
                stripos($assistantText, 'No tengo información sobre') !== false &&
                !preg_match('/contactar.*soporte/i', $assistantText)
            ) {
                $confidence = 0.8; // pregunta irrelevante, normal
            }
            // Caso 2: pregunta relevante pero documentación incompleta
            elseif (preg_match('/contactar.*soporte/i', $assistantText)) {
                $confidence = 0.2; // sugerir soporte
            }
            // Caso 3: respuesta válida
            else {
                $confidence = 0.8;
            }
            // Guardar conversación en DB
            ChatConversation::create([
                'user_id' => $userId,
                'question' => $userQuestion,
                'answer' => $assistantText,
                'relevant_documents' => $relevantDocs->pluck('title')->toArray(),
                'confidence' => $confidence,
                'response_time_ms' => round((microtime(true) - $startTime) * 1000)
            ]);

            return response()->json([
                'response' => $assistantText,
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
