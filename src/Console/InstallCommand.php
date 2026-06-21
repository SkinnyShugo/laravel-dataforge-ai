<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'dataforge-ai:install {--migrate : Run migrations after publishing}';

    protected $description = 'Publish DataForge AI configuration and migrations.';

    public function handle(): int
    {
        $this->call('vendor:publish', [
            '--provider' => 'Skinny\\DataForgeAI\\DataForgeAIServiceProvider',
            '--tag' => 'dataforge-ai-config',
        ]);

        $this->call('vendor:publish', [
            '--provider' => 'Skinny\\DataForgeAI\\DataForgeAIServiceProvider',
            '--tag' => 'laravel-migrations',
        ]);

        if ($this->option('migrate')) {
            $this->call('migrate');
        }

        $this->components->info('DataForge AI installed.');

        return self::SUCCESS;
    }
}
