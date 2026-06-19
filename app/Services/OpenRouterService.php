<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenRouterService
{
    public function chat(array $messages, string $model, float $temperature, int $maxTokens): string
    {
        $apiKey = config('services.openrouter.key');

        if (! $apiKey) {
            return 'Erro: a chave da API OpenRouter não está configurada.';
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$apiKey,
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => config('app.name', 'AI Chat'),
        ])->post(config('services.openrouter.base_url').'/chat/completions', [
            'model' => $model,
            'messages' => $messages,
            'temperature' => $temperature,
            'max_tokens' => $maxTokens,
        ]);

        if ($response->failed()) {
            return 'Erro ao contactar o OpenRouter: '.$response->body();
        }

        return $response->json('choices.0.message.content')
            ?? 'Erro: resposta inválida do modelo.';
    }

    public function models(): array
    {
        $apiKey = config('services.openrouter.key');

        if (! $apiKey) {
            return [];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$apiKey,
        ])->get(
            config('services.openrouter.base_url').'/models'
        );

        if ($response->failed()) {
            return [];
        }

        return collect($response->json('data', []))
            ->map(fn ($model) => [
                'id' => $model['id'],
                'name' => $model['name'] ?? $model['id'],
            ])
            ->values()
            ->toArray();
    }
}
