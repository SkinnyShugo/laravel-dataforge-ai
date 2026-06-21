<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Skinny\DataForgeAI\Support\PythonRunner;

class InstallModelCommand extends Command
{
    protected $signature = 'dataforge-ai:model:install
        {repo_id? : Hugging Face model repo ID}
        {--revision=main : Hugging Face revision}
        {--path= : Local model install path}
        {--provider=huggingface-local : Provider config to use}';

    protected $description = 'Download and install a Hugging Face model for DataForge AI.';

    public function handle(PythonRunner $runner): int
    {
        $provider = $this->option('provider');
        $repoId = $this->argument('repo_id') ?: config("dataforge-ai.providers.{$provider}.model.repo_id");
        $revision = $this->option('revision') ?: config("dataforge-ai.providers.{$provider}.model.revision", 'main');
        $path = $this->option('path') ?: config("dataforge-ai.providers.{$provider}.model.local_path");
        $python = config("dataforge-ai.providers.{$provider}.python.bin");

        $result = Process::timeout(1800)
            ->run([
                $python,
                $runner->packagePath('python/dataforge_hf/install_model.py'),
                '--repo-id',
                $repoId,
                '--revision',
                $revision,
                '--local-dir',
                $path,
            ]);

        if ($result->failed()) {
            $this->error($result->errorOutput());

            return self::FAILURE;
        }

        $this->line($result->output());

        return self::SUCCESS;
    }
}
