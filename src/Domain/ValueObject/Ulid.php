<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Domain\ValueObject;

use Ttpryg\InventoryEngine\Support\Ulid as SupportUlid;

/**
 * Alias for Support\Ulid to align with the Domain\ValueObject namespace
 * used by other engines in the ttpryg ecosystem.
 */
final class Ulid
{
    public const MAX_PREFIX_LENGTH = SupportUlid::MAX_PREFIX_LENGTH;

    public static function generate(string $prefix = ''): string
    {
        return SupportUlid::generate($prefix);
    }
}
