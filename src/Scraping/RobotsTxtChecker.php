<?php

namespace Skinny\DataForgeAI\Scraping;

use Illuminate\Support\Facades\Http;

class RobotsTxtChecker
{
    public function allowed(string $url, string $userAgent = '*'): bool
    {
        $base = parse_url($url, PHP_URL_SCHEME).'://'.parse_url($url, PHP_URL_HOST);
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        try {
            $robots = Http::timeout(10)->get($base.'/robots.txt');
        } catch (\Throwable) {
            return true;
        }

        if (! $robots->ok()) {
            return true;
        }

        foreach (explode("\n", $robots->body()) as $line) {
            $line = trim($line);

            if (stripos($line, 'Disallow:') === 0) {
                $disallowed = trim(substr($line, 9));

                if ($disallowed !== '' && str_starts_with($path, $disallowed)) {
                    return false;
                }
            }
        }

        return true;
    }
}
