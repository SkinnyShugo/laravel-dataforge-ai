<?php

namespace Skinny\DataForgeAI\Scraping;

class HtmlExtractor
{
    public function text(string $html): string
    {
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
        $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);

        return trim(html_entity_decode(strip_tags($html)));
    }
}
