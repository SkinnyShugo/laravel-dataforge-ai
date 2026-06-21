<?php

namespace Skinny\DataForgeAI\Providers;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\Contracts\AIProvider;
use Skinny\DataForgeAI\Support\ExtractsText;

class GeminiProvider implements AIProvider
{
    use ExtractsText;

    public function __construct(protected string $name, protected array $config)
    {
    }

    public function chat(array $messages, array $options = []): array
    {
        $response = $this->client()
            ->post('/models/'.($options['model'] ?? $this->config['model']).':generateContent', [
                'contents' => $this->toGeminiContents($messages),
                'generationConfig' => [
                    'temperature' => $options['temperature'] ?? 0.1,
                ],
            ])
            ->throw()
            ->json();

        return [
            'raw' => $response,
            'text' => $this->extractGeminiText($response),
        ];
    }

    public function structured(array $messages, array $schema, array $options = []): array
    {
        $response = $this->client()
            ->post('/models/'.($options['model'] ?? $this->config['model']).':generateContent', [
                'contents' => $this->toGeminiContents($messages),
                'generationConfig' => [
                    'temperature' => $options['temperature'] ?? 0.1,
                    'responseFormat' => [
                        'text' => [
                            'mimeType' => 'application/json',
                            'schema' => $schema,
                        ],
                    ],
                ],
            ])
            ->throw()
            ->json();

        $text = $this->extractGeminiText($response);

        return [
            'raw' => $response,
            'text' => $text,
            'data' => $this->decodeJsonText($text),
        ];
    }

    public function embed(string|array $input, array $options = []): array
    {
        $items = is_array($input) ? $input : [$input];

        return $this->client()
            ->post('/models/'.($options['model'] ?? $this->config['embedding_model']).':batchEmbedContents', [
                'requests' => array_map(fn ($text) => [
                    'model' => 'models/'.($options['model'] ?? $this->config['embedding_model']),
                    'content' => [
                        'parts' => [['text' => (string) $text]],
                    ],
                ], $items),
            ])
            ->throw()
            ->json();
    }

    protected function client(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::baseUrl(rtrim($this->config['base_url'], '/'))
            ->timeout((int) ($this->config['timeout'] ?? 120))
            ->acceptJson()
            ->asJson()
            ->withHeaders(['x-goog-api-key' => (string) $this->config['api_key']]);
    }

    protected function toGeminiContents(array $messages): array
    {
        return array_map(function (array $message) {
            $role = ($message['role'] ?? 'user') === 'assistant' ? 'model' : 'user';

            return [
                'role' => $role,
                'parts' => [
                    ['text' => (string) ($message['content'] ?? '')],
                ],
            ];
        }, array_values(array_filter($messages, fn ($message) => ($message['role'] ?? null) !== 'system')));
    }

    protected function extractGeminiText(array $response): string
    {
        $parts = data_get($response, 'candidates.0.content.parts', []);

        return trim(implode("\n", array_filter(array_map(fn ($part) => $part['text'] ?? null, $parts))));
    }
}
