<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Contracts;

use Ttpryg\InventoryEngine\Entities\StockReservation;

interface StockReservationRepositoryInterface
{
    public function save(StockReservation $reservation): void;

    public function findById(string $id): ?StockReservation;

    /**
     * @return list<StockReservation>
     */
    public function findByReference(string $referenceType, string $referenceId): array;

    /**
     * @return list<StockReservation>
     */
    public function findExpiredActiveReservations(): array;

    /**
     * @return list<StockReservation>
     */
    public function findAll(?string $status = null, ?string $referenceType = null, ?string $referenceId = null, int $limit = 50, int $offset = 0): array;
}
