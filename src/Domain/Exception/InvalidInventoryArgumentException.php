<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Domain\Exception;

use InvalidArgumentException;

final class InvalidInventoryArgumentException extends InvalidArgumentException implements \Ttpryg\InventoryEngine\Exceptions\ExceptionInterface, ExceptionInterface {}
