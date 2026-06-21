<?php

namespace Skinny\DataForgeAI\Providers;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\Contracts\AIProvider;
use Skinny\DataForgeAI\Support\ExtractsText;

class OllamaProvider implements AIProvider
{
    use ExtractsText;

    public function __construct(protected string $name, protected array $config)
    {
    }

    public function chat(array $messages, array $options = []): array
    {
        return Http::timeout((int) ($this->config['timeout'] ?? 120))
            ->post(rtrim($this->config['url'], '/').'/api/chat', array_filter([
                'model' => $options['model'] ?? $this->config['model'],
                'messages' => $messages,
                'stream' => false,
                'format' => $options['format'] ?? null,
                'options' => $options['options'] ?? null,
            ], fn ($value) => $value !== null))
            ->throw()
            ->json();
    }

    public function structured(array $messages, array $schema, array $options = []): array
    {
        $response = $this->chat($messages, $options + ['format' => $schema]);
        $text = data_get($response, 'message.content', data_get($response, 'response', ''));

        return [
            'raw' => $response,
            'text' => $text,
            'data' => $this->decodeJsonText((string) $text),
        ];
    }

    public function embed(string|array $input, array $options = []): array
    {
        return Http::timeout((int) ($this->config['timeout'] ?? 120))
            ->post(rtrim($this->config['url'], '/').'/api/embed', [
                'model' => $options['model'] ?? $this->config['embedding_model'],
                'input' => $input,
            ])
            ->throw()
            ->json();
    }
}
