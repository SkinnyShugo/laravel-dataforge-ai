<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Skinny\DataForgeAI\Training\ModelVersion;

class ModelRollbackCommand extends Command
{
    protected $signature = 'dataforge-ai:model:rollback {--provider=huggingface-agent}';

    protected $description = 'Rollback to the latest archived model version.';

    public function handle(): int
    {
        $provider = $this->option('provider');
        $previous = ModelVersion::query()->where('provider', $provider)->where('status', 'archived')->latest()->first();

        if (! $previous) {
            $this->components->error('No archived model version is available.');

            return self::FAILURE;
        }

        ModelVersion::query()->where('provider', $provider)->where('status', 'active')->update(['status' => 'archived']);
        $previous->update(['status' => 'active']);

        $this->components->info("Rolled back to {$previous->model_path}");

        return self::SUCCESS;
    }
}
