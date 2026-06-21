<?php

namespace Skinny\DataForgeAI\Pipelines;

class PipelineRunner
{
    public function run(DataPipeline $pipeline): array
    {
        return $pipeline->run();
    }
}
