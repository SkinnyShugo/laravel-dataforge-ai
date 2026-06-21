<?php

namespace Skinny\DataForgeAI\Scraping;

class ScrapingPolicy
{
    public function validate(string $url, array $policy = []): void
    {
        $policy = $policy + config('dataforge-ai.scraping', []);
        $host = parse_url($url, PHP_URL_HOST);
        $scheme = parse_url($url, PHP_URL_SCHEME);

        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new \InvalidArgumentException('Only HTTP and HTTPS URLs can be scraped.');
        }

        if (! $host) {
            throw new \InvalidArgumentException('A valid URL host is required.');
        }

        if (($policy['allowed_domains'] ?? []) !== [] && ! in_array($host, $policy['allowed_domains'], true)) {
            throw new \InvalidArgumentException("Domain [{$host}] is not allowlisted.");
        }

        if (in_array($host, $policy['blocked_domains'] ?? [], true)) {
            throw new \InvalidArgumentException("Domain [{$host}] is blocked.");
        }

        if (! ($policy['allow_private_networks'] ?? false) && $this->looksPrivate($host)) {
            throw new \InvalidArgumentException('Private network scraping is disabled.');
        }
    }

    protected function looksPrivate(string $host): bool
    {
        return $host === 'localhost'
            || str_starts_with($host, '127.')
            || str_starts_with($host, '10.')
            || str_starts_with($host, '192.168.')
            || preg_match('/^172\.(1[6-9]|2\d|3[01])\./', $host);
    }
}
