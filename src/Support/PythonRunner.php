<?php

namespace Skinny\DataForgeAI\Support;

use Illuminate\Support\Facades\Process;
use RuntimeException;

class PythonRunner
{
    public function run(string $endpoint, array $payload, array $options = []): array
    {
        $provider = $options['provider'] ?? 'huggingface-local';
        $config = config("dataforge-ai.providers.{$provider}");

        if (! is_array($config)) {
            throw new RuntimeException("Python provider [{$provider}] is not configured.");
        }

        $python = $options['python'] ?? data_get($config, 'python.bin');
        $script = $options['script'] ?? $this->packagePath('python/dataforge_hf/predict.py');
        $timeout = (int) ($options['timeout'] ?? $config['timeout'] ?? 120);

        $result = Process::timeout($timeout)
            ->env($this->environment($config, $options))
            ->input(json_encode($payload, JSON_THROW_ON_ERROR))
            ->run([$python, $script, '--endpoint', $endpoint]);

        if ($result->failed()) {
            throw new RuntimeException(trim($result->errorOutput()) ?: 'Python runtime request failed.');
        }

        $decoded = json_decode($result->output(), true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Python runtime returned invalid JSON: '.$result->output());
        }

        return $decoded;
    }

    public function packagePath(string $path = ''): string
    {
        return dirname(__DIR__, 2).($path ? DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path) : '');
    }

    public function environment(array $config, array $overrides = []): array
    {
        return array_filter([
            'PYTHONPATH' => $this->packagePath('python'),
            'DATAFORGE_HF_MODEL_PATH' => $overrides['model_path'] ?? data_get($config, 'model.local_path'),
            'DATAFORGE_HF_MODEL_REPO_ID' => $overrides['repo_id'] ?? data_get($config, 'model.repo_id'),
            'DATAFORGE_HF_REVISION' => $overrides['revision'] ?? data_get($config, 'model.revision', 'main'),
            'DATAFORGE_HF_TASK' => $overrides['task'] ?? data_get($config, 'model.task', 'text-classification'),
            'DATAFORGE_HF_EMBEDDING_MODEL' => $overrides['embedding_model'] ?? data_get($config, 'model.embedding_model'),
            'DATAFORGE_SCRAPER_USER_AGENT' => config('dataforge-ai.scraping.user_agent'),
        ], fn ($value) => $value !== null && $value !== '');
    }
}
