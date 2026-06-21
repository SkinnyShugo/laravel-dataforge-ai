<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Skinny\DataForgeAI\Support\PythonRunner;

class ModelEvaluateCommand extends Command
{
    protected $signature = 'dataforge-ai:model:evaluate
        {--model= : Model path to evaluate}
        {--dataset= : Evaluation dataset JSONL}
        {--provider=huggingface-agent}';

    protected $description = 'Evaluate a local Hugging Face model against a DataForge JSONL dataset.';

    public function handle(PythonRunner $runner): int
    {
        $provider = $this->option('provider');
        $model = $this->option('model') ?: config("dataforge-ai.providers.{$provider}.model.local_path");
        $dataset = $this->option('dataset') ?: config('dataforge-ai.training.dataset_path');
        $python = config("dataforge-ai.providers.{$provider}.python.bin");

        $result = Process::timeout(3600)
            ->run([$python, $runner->packagePath('python/dataforge_agent/training/evaluate.py'), '--model', $model, '--dataset', $dataset]);

        $this->line($result->output() ?: $result->errorOutput());

        return $result->successful() ? self::SUCCESS : self::FAILURE;
    }
}
