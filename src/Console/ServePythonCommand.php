<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Skinny\DataForgeAI\Support\PythonRunner;

class ServePythonCommand extends Command
{
    protected $signature = 'dataforge-ai:serve-python
        {--host=127.0.0.1}
        {--port=8765}
        {--provider=huggingface-agent}';

    protected $description = 'Run the DataForge AI Python FastAPI runtime.';

    public function handle(PythonRunner $runner): int
    {
        $provider = $this->option('provider');
        $config = config("dataforge-ai.providers.{$provider}");
        $python = data_get($config, 'python.bin');

        $this->components->info("Starting DataForge Python runtime on {$this->option('host')}:{$this->option('port')}");

        $result = Process::forever()
            ->path($runner->packagePath('python'))
            ->env($runner->environment($config))
            ->tty(Process::isTtySupported())
            ->run([
                $python,
                '-m',
                'uvicorn',
                'dataforge_agent.server:app',
                '--host',
                $this->option('host'),
                '--port',
                (string) $this->option('port'),
            ], function (string $type, string $output): void {
                $this->output->write($output);
            });

        return $result->successful() ? self::SUCCESS : self::FAILURE;
    }
}
