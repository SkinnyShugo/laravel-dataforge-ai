<?php

namespace Skinny\DataForgeAI\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Skinny\DataForgeAI\Contracts\AIProvider provider(?string $name = null)
 * @method static \Skinny\DataForgeAI\Contracts\DataConnector connector(string $name, array $options = [])
 * @method static \Skinny\DataForgeAI\Contracts\DataConnector source(string $name, array $options = [])
 * @method static \Skinny\DataForgeAI\Mapping\AIMapper mapper()
 * @method static \Skinny\DataForgeAI\Pipelines\DataPipeline pipeline(?string $name = null)
 * @method static \Skinny\DataForgeAI\Agents\DataAgent agent()
 * @method static \Skinny\DataForgeAI\Extraction\Extractor extract()
 * @method static \Skinny\DataForgeAI\Scraping\Scraper scrape(?string $url = null)
 * @method static \Skinny\DataForgeAI\MCP\McpClient mcp(?string $server = null)
 * @method static \Skinny\DataForgeAI\Training\TrainingDatasetBuilder training()
 * @method static \Skinny\DataForgeAI\Training\ModelManager model()
 */
class DataForge extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'dataforge-ai';
    }
}
