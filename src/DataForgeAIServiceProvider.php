<?php

namespace Skinny\DataForgeAI;

use Illuminate\Support\ServiceProvider;
use Skinny\DataForgeAI\Console\ExportTrainingDataCommand;
use Skinny\DataForgeAI\Console\InstallCommand;
use Skinny\DataForgeAI\Console\InstallModelCommand;
use Skinny\DataForgeAI\Console\InstallPythonCommand;
use Skinny\DataForgeAI\Console\ModelEvaluateCommand;
use Skinny\DataForgeAI\Console\ModelPromoteCommand;
use Skinny\DataForgeAI\Console\ModelRollbackCommand;
use Skinny\DataForgeAI\Console\ModelTestCommand;
use Skinny\DataForgeAI\Console\ServePythonCommand;
use Skinny\DataForgeAI\Console\SyncGoogleSheetCommand;
use Skinny\DataForgeAI\Console\TestProviderCommand;
use Skinny\DataForgeAI\Console\TrainModelCommand;

class DataForgeAIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/dataforge-ai.php', 'dataforge-ai');

        $this->app->singleton(DataForgeManager::class, fn ($app) => new DataForgeManager($app));
        $this->app->alias(DataForgeManager::class, 'dataforge-ai');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/dataforge-ai.php' => config_path('dataforge-ai.php'),
        ], 'dataforge-ai-config');

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ]);

        if (config('dataforge-ai.routes.enabled')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        }

        if ($this->app->runningInConsole()) {
            $this->commands([
                ExportTrainingDataCommand::class,
                InstallCommand::class,
                InstallPythonCommand::class,
                InstallModelCommand::class,
                ModelEvaluateCommand::class,
                ModelPromoteCommand::class,
                ModelRollbackCommand::class,
                ModelTestCommand::class,
                ServePythonCommand::class,
                TestProviderCommand::class,
                SyncGoogleSheetCommand::class,
                TrainModelCommand::class,
            ]);
        }
    }
}
