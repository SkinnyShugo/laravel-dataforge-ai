<?php

namespace Skinny\DataForgeAI\Tests\Unit;

use Skinny\DataForgeAI\Tests\TestCase;
use Skinny\DataForgeAI\Transformations\NormalizeCurrency;
use Skinny\DataForgeAI\Transformations\NormalizePhoneNumber;

class TransformationTest extends TestCase
{
    public function test_it_normalizes_currency(): void
    {
        $this->assertSame(2500.0, app(NormalizeCurrency::class)->transform('R2,500'));
    }

    public function test_it_normalizes_south_african_phone_numbers(): void
    {
        $this->assertSame('+27821234567', app(NormalizePhoneNumber::class)->transform('082 123 4567', [], ['country' => 'ZA']));
    }
}
