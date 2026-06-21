<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Skinny\DataForgeAI\DataForgeManager;

class TestProviderCommand extends Command
{
    protected $signature = 'dataforge-ai:test {provider? : ollama, openai, or gemini}';

    protected $description = 'Send a small test request to a DataForge AI provider.';

    public function handle(DataForgeManager $manager): int
    {
        $provider = $this->argument('provider') ?: config('dataforge-ai.default_provider');

        $response = $manager->provider($provider)->chat([
            ['role' => 'user', 'content' => 'Reply with the words DataForge AI ready.'],
        ], ['max_output_tokens' => 30]);

        $this->line($response['text'] ?? data_get($response, 'message.content', json_encode($response)));

        return self::SUCCESS;
    }
}
