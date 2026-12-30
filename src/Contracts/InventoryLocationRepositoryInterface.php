<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Contracts;

use Ttpryg\InventoryEngine\Entities\InventoryLocation;

interface InventoryLocationRepositoryInterface
{
    public function save(InventoryLocation $location): void;

    public function findById(string $id): ?InventoryLocation;

    public function findByLocation(string $locationType, string $locationId): ?InventoryLocation;

    public function findByCode(string $code): ?InventoryLocation;

    /**
     * @return list<InventoryLocation>
     */
    public function findAll(?string $locationType = null, ?bool $isActive = null, int $limit = 50, int $offset = 0): array;

    public function delete(string $id): bool;
}
