<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Skinny\DataForgeAI\Training\TrainingDatasetBuilder;

class ExportTrainingDataCommand extends Command
{
    protected $signature = 'dataforge-ai:training:export
        {--task=mapping : Training task type}
        {--path= : JSONL output path}';

    protected $description = 'Export human-approved training examples to JSONL.';

    public function handle(TrainingDatasetBuilder $builder): int
    {
        $path = $this->option('path') ?: config('dataforge-ai.training.dataset_path');
        $count = $builder->exportJsonl($this->option('task'), $path);

        $this->components->info("Exported {$count} training examples to {$path}");

        return self::SUCCESS;
    }
}
