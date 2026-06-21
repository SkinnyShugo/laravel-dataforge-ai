<?php

use Skinny\DataForgeAI\Facades\DataForge;

$records = DataForge::extract()
    ->fromUrl('https://example.com/business-directory')
    ->schema([
        'company_name' => 'required|string',
        'phone' => 'nullable|string',
        'email' => 'nullable|email',
        'website' => 'nullable|url',
        'province' => 'nullable|string',
    ])
    ->withPolicy([
        'respect_robots_txt' => true,
        'max_pages' => 1,
        'delay_seconds' => 3,
    ])
    ->using('huggingface-agent')
    ->preview();

$agentResult = DataForge::agent()
    ->task('Extract business records from this page and map them to my CRM schema.')
    ->url('https://example.com/business-directory')
    ->schema([
        'company_name' => 'required|string',
        'phone' => 'nullable|string',
        'email' => 'nullable|email',
        'website' => 'nullable|url',
    ])
    ->using('huggingface-agent')
    ->run();

$mcpResult = DataForge::mcp()
    ->tool('dataforge.extract_url')
    ->call([
        'url' => 'https://example.com/business-directory',
        'schema' => [
            'company_name' => 'required|string',
            'phone' => 'nullable|string',
        ],
    ]);
