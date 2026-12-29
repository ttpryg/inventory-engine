<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Exceptions;

use InvalidArgumentException;

/**
 * Exception thrown when an invalid argument is provided to ULID generation.
 *
 * Extends InvalidArgumentException to allow catching either this specific
 * exception or the base InvalidArgumentException, while also implementing
 * the library's ExceptionInterface for unified error handling.
 */
final class InvalidInventoryArgumentException extends InvalidArgumentException implements \Ttpryg\InventoryEngine\Domain\Exception\ExceptionInterface, ExceptionInterface {}
