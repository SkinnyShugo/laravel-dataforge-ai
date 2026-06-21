<?php

namespace Skinny\DataForgeAI;

use Illuminate\Contracts\Foundation\Application;
use InvalidArgumentException;
use Skinny\DataForgeAI\Agents\DataAgent;
use Skinny\DataForgeAI\Contracts\AIProvider;
use Skinny\DataForgeAI\Contracts\DataConnector;
use Skinny\DataForgeAI\Extraction\Extractor;
use Skinny\DataForgeAI\Mapping\AIMapper;
use Skinny\DataForgeAI\MCP\McpClient;
use Skinny\DataForgeAI\Pipelines\DataPipeline;
use Skinny\DataForgeAI\Scraping\Scraper;
use Skinny\DataForgeAI\Training\ModelManager;
use Skinny\DataForgeAI\Training\TrainingDatasetBuilder;

class DataForgeManager
{
    /** @var array<string, AIProvider> */
    protected array $providers = [];

    public function __construct(protected Application $app)
    {
    }

    public function provider(?string $name = null): AIProvider
    {
        $name ??= config('dataforge-ai.default_provider');

        if (isset($this->providers[$name])) {
            return $this->providers[$name];
        }

        $config = config("dataforge-ai.providers.{$name}");

        if (! is_array($config) || ! isset($config['driver'])) {
            throw new InvalidArgumentException("DataForge AI provider [{$name}] is not configured.");
        }

        $provider = $this->app->make($config['driver'], [
            'name' => $name,
            'config' => $config,
        ]);

        if (! $provider instanceof AIProvider) {
            throw new InvalidArgumentException("DataForge AI provider [{$name}] must implement ".AIProvider::class.'.');
        }

        return $this->providers[$name] = $provider;
    }

    public function connector(string $name, array $options = []): DataConnector
    {
        $config = config("dataforge-ai.connectors.{$name}");

        if (! is_array($config) || ! isset($config['driver'])) {
            throw new InvalidArgumentException("DataForge connector [{$name}] is not configured.");
        }

        $connector = $this->app->make($config['driver'], [
            'name' => $name,
            'config' => $config,
        ]);

        if (! $connector instanceof DataConnector) {
            throw new InvalidArgumentException("DataForge connector [{$name}] must implement ".DataConnector::class.'.');
        }

        return $connector->configure($options);
    }

    public function source(string $name, array $options = []): DataConnector
    {
        return $this->connector($name, $options);
    }

    public function mapper(): AIMapper
    {
        return $this->app->make(AIMapper::class);
    }

    public function pipeline(?string $name = null): DataPipeline
    {
        return $this->app->make(DataPipeline::class, ['name' => $name]);
    }

    public function agent(): DataAgent
    {
        return $this->app->make(DataAgent::class);
    }

    public function extract(): Extractor
    {
        return $this->app->make(Extractor::class);
    }

    public function scrape(?string $url = null): Scraper
    {
        $scraper = $this->app->make(Scraper::class);

        return $url ? $scraper->url($url) : $scraper;
    }

    public function mcp(?string $server = null): McpClient
    {
        return $this->app->make(McpClient::class)->server($server);
    }

    public function training(): TrainingDatasetBuilder
    {
        return $this->app->make(TrainingDatasetBuilder::class);
    }

    public function model(): ModelManager
    {
        return $this->app->make(ModelManager::class);
    }
}
