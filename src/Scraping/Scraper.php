<?php

namespace Skinny\DataForgeAI\Scraping;

use Illuminate\Support\Facades\Http;

class Scraper
{
    protected ?string $url = null;

    protected array $policy = [];

    protected array $extractFields = [];

    public function __construct(
        protected ScrapingPolicy $scrapingPolicy,
        protected RobotsTxtChecker $robots,
        protected HtmlExtractor $htmlExtractor,
    ) {
    }

    public function url(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function respectRobotsTxt(bool $enabled = true): static
    {
        $this->policy['respect_robots_txt'] = $enabled;

        return $this;
    }

    public function rateLimit(int $seconds): static
    {
        $this->policy['delay_seconds'] = $seconds;

        return $this;
    }

    public function maxPages(int $pages): static
    {
        $this->policy['max_pages'] = $pages;

        return $this;
    }

    public function extract(array $fields): static
    {
        $this->extractFields = $fields;

        return $this;
    }

    public function withPolicy(array $policy): static
    {
        $this->policy = $policy + $this->policy;

        return $this;
    }

    public function run(): array
    {
        if (! $this->url) {
            throw new \LogicException('A scraper URL is required.');
        }

        $policy = $this->policy + config('dataforge-ai.scraping', []);
        $this->scrapingPolicy->validate($this->url, $policy);

        if (($policy['respect_robots_txt'] ?? true) && ! $this->robots->allowed($this->url, $policy['user_agent'])) {
            throw new \RuntimeException('robots.txt disallows scraping this URL.');
        }

        $response = Http::withHeaders(['User-Agent' => $policy['user_agent']])
            ->timeout(30)
            ->get($this->url)
            ->throw();

        $html = substr($response->body(), 0, (int) $policy['max_response_bytes']);

        return [
            'status' => 'success',
            'url' => $this->url,
            'text' => $this->htmlExtractor->text($html),
            'html' => $html,
            'extract_fields' => $this->extractFields,
            'policy' => $policy,
        ];
    }
}
