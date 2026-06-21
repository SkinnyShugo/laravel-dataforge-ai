<?php

namespace Skinny\DataForgeAI\Scraping;

class ScrapingResult
{
    public function __construct(public readonly array $payload)
    {
    }

    public function text(): ?string
    {
        return $this->payload['text'] ?? null;
    }

    public function toArray(): array
    {
        return $this->payload;
    }
}
