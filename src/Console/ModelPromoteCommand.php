<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Skinny\DataForgeAI\Training\ModelVersion;

class ModelPromoteCommand extends Command
{
    protected $signature = 'dataforge-ai:model:promote {model : Model path to mark active} {--provider=huggingface-agent} {--version= : Version label}';

    protected $description = 'Promote a trained model version to active.';

    public function handle(): int
    {
        ModelVersion::query()->where('provider', $this->option('provider'))->where('status', 'active')->update(['status' => 'archived']);

        ModelVersion::query()->create([
            'provider' => $this->option('provider'),
            'base_model' => config("dataforge-ai.providers.{$this->option('provider')}.model.repo_id"),
            'model_path' => $this->argument('model'),
            'version' => $this->option('version') ?: now()->format('YmdHis'),
            'status' => 'active',
            'metrics' => [],
        ]);

        $this->components->info('Model promoted.');

        return self::SUCCESS;
    }
}
