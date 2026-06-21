<?php

namespace Skinny\DataForgeAI\Providers;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\Contracts\AIProvider;
use Skinny\DataForgeAI\Support\PythonRunner;

class HuggingFaceLocalProvider implements AIProvider
{
    public function __construct(protected string $name, protected array $config)
    {
    }

    public function chat(array $messages, array $options = []): array
    {
        return $this->request('chat', [
            'messages' => $messages,
            'options' => $options,
        ]);
    }

    public function structured(array $messages, array $schema, array $options = []): array
    {
        $response = $this->request('map', [
            'messages' => $messages,
            'schema' => $schema,
            'options' => $options,
        ]);

        return [
            'raw' => $response,
            'text' => json_encode($response['data'] ?? $response['result'] ?? $response),
            'data' => $response['data'] ?? $response['result'] ?? $response,
        ];
    }

    public function embed(string|array $input, array $options = []): array
    {
        return $this->request('embed', [
            'input' => $input,
            'options' => $options,
        ]);
    }

    protected function request(string $endpoint, array $payload): array
    {
        if (($this->config['mode'] ?? 'http') === 'cli') {
            return app(PythonRunner::class)->run($endpoint, $payload, [
                'provider' => $this->name,
                'timeout' => $this->config['timeout'] ?? 120,
            ]);
        }

        return Http::timeout((int) ($this->config['timeout'] ?? 120))
            ->post(rtrim(data_get($this->config, 'python.server_url'), '/')."/{$endpoint}", $payload)
            ->throw()
            ->json();
    }
}
