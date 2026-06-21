<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Skinny\DataForgeAI\Support\PythonRunner;

class TrainModelCommand extends Command
{
    protected $signature = 'dataforge-ai:model:train
        {--dataset= : Path to training JSONL dataset}
        {--output= : Output model path}
        {--base= : Base model or local model path}
        {--provider=huggingface-agent}';

    protected $description = 'Train or fine-tune a local Hugging Face model from approved DataForge examples.';

    public function handle(PythonRunner $runner): int
    {
        $provider = $this->option('provider');
        $dataset = $this->option('dataset') ?: config('dataforge-ai.training.dataset_path');
        $output = $this->option('output') ?: config('dataforge-ai.training.model_output_path');
        $base = $this->option('base') ?: config("dataforge-ai.providers.{$provider}.model.local_path");
        $python = config("dataforge-ai.providers.{$provider}.python.bin");

        $result = Process::timeout(7200)
            ->run([
                $python,
                $runner->packagePath('python/dataforge_agent/training/train.py'),
                '--dataset',
                $dataset,
                '--output',
                $output,
                '--base',
                $base,
            ]);

        if ($result->failed()) {
            $this->error($result->errorOutput());

            return self::FAILURE;
        }

        $this->line($result->output());

        return self::SUCCESS;
    }
}
