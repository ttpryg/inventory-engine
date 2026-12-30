<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Repositories;

use Ttpryg\InventoryEngine\Contracts\InventoryStockRepositoryInterface;
use Ttpryg\InventoryEngine\Entities\InventoryStock;

class MemoryInventoryStockRepository implements InventoryStockRepositoryInterface
{
    /** @var array<string, InventoryStock> */
    private array $stocks = [];

    public function save(InventoryStock $stock): void
    {
        $this->stocks[$stock->id] = $stock;
    }

    public function findById(string $id): ?InventoryStock
    {
        return $this->stocks[$id] ?? null;
    }

    public function findByIdForUpdate(string $id): ?InventoryStock
    {
        return $this->findById($id);
    }

    public function findByLocationAndProduct(string $locationType, string $locationId, string $productId, ?string $variantId = null): ?InventoryStock
    {
        foreach ($this->stocks as $stock) {
            if ($stock->locationType === $locationType && $stock->locationId === $locationId && $stock->productId === $productId) {
                if ($variantId === null || $stock->variantId === $variantId) {
                    return $stock;
                }
            }
        }

        return null;
    }

    public function findByLocationAndProductForUpdate(string $locationType, string $locationId, string $productId, ?string $variantId = null): ?InventoryStock
    {
        return $this->findByLocationAndProduct($locationType, $locationId, $productId, $variantId);
    }

    public function findByProduct(string $productId, ?string $variantId = null): array
    {
        $result = [];
        foreach ($this->stocks as $stock) {
            if ($stock->productId === $productId) {
                if ($variantId === null || $stock->variantId === $variantId) {
                    $result[] = $stock;
                }
            }
        }

        return $result;
    }

    public function findLowStockItems(?string $locationType = null, ?string $locationId = null): array
    {
        $result = [];
        foreach ($this->stocks as $stock) {
            if ($locationType === null || ($stock->locationType === $locationType && $stock->locationId === $locationId)) {
                if ($stock->isLowStock()) {
                    $result[] = $stock;
                }
            }
        }

        return $result;
    }

    /**
     * @return list<InventoryStock>
     */
    public function findAll(?string $locationType = null, ?string $locationId = null, ?string $productId = null, int $limit = 50, int $offset = 0): array
    {
        $filtered = array_values(array_filter(
            $this->stocks,
            function (InventoryStock $stock) use ($locationType, $locationId, $productId): bool {
                if ($locationType !== null && $stock->locationType !== $locationType) {
                    return false;
                }

                if ($locationId !== null && $stock->locationId !== $locationId) {
                    return false;
                }

                return ! ($productId !== null && $stock->productId !== $productId);
            }
        ));

        return array_slice($filtered, $offset, $limit);
    }
}
