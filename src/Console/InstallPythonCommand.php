<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Skinny\DataForgeAI\Support\PythonRunner;

class InstallPythonCommand extends Command
{
    protected $signature = 'dataforge-ai:install-python
        {--python= : Python executable to use}
        {--no-deps : Only create/check the virtual environment}';

    protected $description = 'Create the DataForge AI Python virtual environment and install runtime dependencies.';

    public function handle(PythonRunner $runner): int
    {
        $venv = config('dataforge-ai.providers.huggingface-local.python.venv_path');
        $python = $this->option('python') ?: $this->detectPython();
        $venvPython = config('dataforge-ai.providers.huggingface-local.python.bin');

        File::ensureDirectoryExists(dirname($venv));

        if (! File::exists($venvPython)) {
            $this->components->info("Creating Python virtual environment at {$venv}");
            $result = Process::timeout(600)->run([$python, '-m', 'venv', $venv]);

            if ($result->failed()) {
                $this->error($result->errorOutput());

                return self::FAILURE;
            }
        }

        $this->runProcess([$venvPython, '-m', 'pip', 'install', '--upgrade', 'pip'], 600);

        if (! $this->option('no-deps')) {
            $this->runProcess([$venvPython, '-m', 'pip', 'install', '-r', $runner->packagePath('python/requirements.txt')], 3600);
        }

        File::ensureDirectoryExists(storage_path('dataforge-ai/python'));
        File::put(storage_path('dataforge-ai/python/runtime.json'), json_encode([
            'python' => $venvPython,
            'venv' => $venv,
            'installed_at' => now()->toISOString(),
        ], JSON_PRETTY_PRINT));

        $this->components->info('Python runtime installed.');
        $this->line("DATAFORGE_PYTHON_BIN={$venvPython}");
        $this->line("DATAFORGE_PYTHON_VENV={$venv}");

        return self::SUCCESS;
    }

    protected function detectPython(): string
    {
        if ($this->option('python')) {
            return $this->option('python');
        }

        return PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3';
    }

    protected function runProcess(array $command, int $timeout): void
    {
        $result = Process::timeout($timeout)->run($command, function (string $type, string $output): void {
            $this->output->write($output);
        });

        if ($result->failed()) {
            throw new \RuntimeException($result->errorOutput());
        }
    }
}
