<?php

namespace Skinny\DataForgeAI\Tests\Unit;

use InvalidArgumentException;
use Skinny\DataForgeAI\Scraping\ScrapingPolicy;
use Skinny\DataForgeAI\Tests\TestCase;

class ScrapingPolicyTest extends TestCase
{
    public function test_it_blocks_non_http_urls(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(ScrapingPolicy::class)->validate('file:///etc/passwd');
    }

    public function test_it_enforces_allowed_domains(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(ScrapingPolicy::class)->validate('https://example.com', [
            'allowed_domains' => ['allowed.test'],
        ]);
    }
}
