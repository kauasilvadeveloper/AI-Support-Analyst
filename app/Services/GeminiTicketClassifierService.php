<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiTicketClassifierService
{
    /**
     * Recebe o assunto e a descrição do ticket e lê as credenciais do Gemini em config/services.php.
     * Envia uma requisição POST para a API do Gemini solicitando classificação estrita em JSON (categoria e prioridade).
     * Retorna um array validado com category, priority e raw_response, ou lança exceção em caso de falha.
     */
    public function classify(string $subject, string $description): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model');

        if (empty($apiKey)) {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $prompt = <<<PROMPT
        Classifique o seguinte ticket de suporte técnico em JSON.
        Use exatamente estas chaves:
        - "category": uma dentre ["Financeiro", "Técnico", "Acesso", "Dúvida Geral", "Outros"]
        - "priority": uma dentre ["low", "medium", "high"]

        Assunto: {$subject}
        Descrição: {$description}
        PROMPT;

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(15)
            ->post($endpoint, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.1,
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException("Gemini API request failed with status {$response->status()}.");
        }

        $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
        $decoded = json_decode((string) $rawText, true);

        if (! is_array($decoded) || empty($decoded['category']) || empty($decoded['priority'])) {
            throw new RuntimeException('Gemini API returned an invalid JSON classification payload.');
        }

        $allowedPriorities = ['low', 'medium', 'high'];
        $priority = in_array($decoded['priority'], $allowedPriorities, true)
            ? $decoded['priority']
            : 'medium';

        return [
            'category' => (string) $decoded['category'],
            'priority' => $priority,
            'raw_response' => $decoded,
        ];
    }
}
