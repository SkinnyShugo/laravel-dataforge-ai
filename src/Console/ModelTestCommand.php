<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Skinny\DataForgeAI\DataForgeManager;

class ModelTestCommand extends Command
{
    protected $signature = 'dataforge-ai:model:test {--provider=huggingface-agent}';

    protected $description = 'Test the local Hugging Face model runtime.';

    public function handle(DataForgeManager $manager): int
    {
        $provider = $manager->provider($this->option('provider'));
        $response = $provider->chat([
            ['role' => 'user', 'content' => 'DataForge AI runtime health test.'],
        ]);

        $this->line(json_encode($response, JSON_PRETTY_PRINT));

        return self::SUCCESS;
    }
}
