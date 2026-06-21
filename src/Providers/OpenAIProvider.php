<?php

namespace Skinny\DataForgeAI\Providers;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\Contracts\AIProvider;
use Skinny\DataForgeAI\Support\ExtractsText;

class OpenAIProvider implements AIProvider
{
    use ExtractsText;

    public function __construct(protected string $name, protected array $config)
    {
    }

    public function chat(array $messages, array $options = []): array
    {
        $response = $this->client()
            ->post('/responses', array_filter([
                'model' => $options['model'] ?? $this->config['model'],
                'input' => $messages,
                'temperature' => $options['temperature'] ?? 0.1,
                'max_output_tokens' => $options['max_output_tokens'] ?? null,
            ], fn ($value) => $value !== null))
            ->throw()
            ->json();

        return [
            'raw' => $response,
            'text' => $this->extractOpenAIText($response),
            'usage' => $response['usage'] ?? null,
        ];
    }

    public function structured(array $messages, array $schema, array $options = []): array
    {
        $response = $this->client()
            ->post('/responses', array_filter([
                'model' => $options['model'] ?? $this->config['model'],
                'input' => $messages,
                'temperature' => $options['temperature'] ?? 0.1,
                'max_output_tokens' => $options['max_output_tokens'] ?? null,
                'text' => [
                    'format' => [
                        'type' => 'json_schema',
                        'name' => $options['schema_name'] ?? 'dataforge_mapping',
                        'schema' => $schema,
                        'strict' => true,
                    ],
                ],
            ], fn ($value) => $value !== null))
            ->throw()
            ->json();

        $text = $this->extractOpenAIText($response);

        return [
            'raw' => $response,
            'text' => $text,
            'data' => $this->decodeJsonText($text),
            'usage' => $response['usage'] ?? null,
        ];
    }

    public function embed(string|array $input, array $options = []): array
    {
        return $this->client()
            ->post('/embeddings', [
                'model' => $options['model'] ?? $this->config['embedding_model'],
                'input' => $input,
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
            ->withToken((string) $this->config['api_key']);
    }
}
