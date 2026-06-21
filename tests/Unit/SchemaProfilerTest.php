<?php

namespace Skinny\DataForgeAI\Tests\Unit;

use Skinny\DataForgeAI\Mapping\SchemaProfiler;
use Skinny\DataForgeAI\Tests\TestCase;

class SchemaProfilerTest extends TestCase
{
    public function test_it_profiles_columns_and_samples(): void
    {
        $profile = app(SchemaProfiler::class)->profile([
            ['Name' => 'ABC Store', 'Email' => 'owner@example.com', 'Sales Total' => 'R2,500'],
            ['Name' => 'XYZ Store', 'Email' => 'sales@example.com', 'Sales Total' => 'R1,200'],
        ]);

        $this->assertSame(2, $profile['row_count']);
        $this->assertSame('Name', $profile['columns'][0]['name']);
        $this->assertSame('email', $profile['columns'][1]['type_guess']);
        $this->assertSame('number', $profile['columns'][2]['type_guess']);
    }
}
