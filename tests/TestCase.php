<?php

namespace Skinny\DataForgeAI\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Skinny\DataForgeAI\DataForgeAIServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            DataForgeAIServiceProvider::class,
        ];
    }
}
