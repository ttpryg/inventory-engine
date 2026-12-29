<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Ttpryg\InventoryEngine\Exceptions\InvalidInventoryArgumentException;
use Ttpryg\InventoryEngine\Support\Ulid;

class UlidTest extends TestCase
{
    public function test_generate_returns_26_character_ulid(): void
    {
        $ulid = Ulid::generate();

        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', $ulid);
    }

    public function test_generate_prepends_custom_prefix(): void
    {
        $ulid = Ulid::generate('mov_');

        $this->assertMatchesRegularExpression('/^mov_[0-9A-HJKMNP-TV-Z]{26}$/', $ulid);
    }

    public function test_generate_returns_unique_values(): void
    {
        $this->assertNotSame(Ulid::generate('stk_'), Ulid::generate('stk_'));
    }

    public function test_generate_rejects_prefix_longer_than_four_characters(): void
    {
        $this->expectException(InvalidInventoryArgumentException::class);

        Ulid::generate('toolong');
    }
}
