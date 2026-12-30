<?php

declare(strict_types=1);

namespace Ttpryg\InventoryEngine\Repositories;

use DateTimeImmutable;
use Ttpryg\InventoryEngine\Contracts\StockReservationRepositoryInterface;
use Ttpryg\InventoryEngine\Entities\StockReservation;
use Ttpryg\InventoryEngine\Enums\ReservationStatus;

class MemoryStockReservationRepository implements StockReservationRepositoryInterface
{
    /** @var array<string, StockReservation> */
    private array $reservations = [];

    public function save(StockReservation $reservation): void
    {
        $this->reservations[$reservation->id] = $reservation;
    }

    public function findById(string $id): ?StockReservation
    {
        return $this->reservations[$id] ?? null;
    }

    public function findByReference(string $referenceType, string $referenceId): array
    {
        $result = [];
        foreach ($this->reservations as $r) {
            if ($r->referenceType === $referenceType && $r->referenceId === $referenceId) {
                $result[] = $r;
            }
        }

        return $result;
    }

    public function findExpiredActiveReservations(): array
    {
        $now = new DateTimeImmutable;
        $result = [];
        foreach ($this->reservations as $r) {
            if ($r->status === ReservationStatus::ACTIVE && $now > $r->expiresAt) {
                $result[] = $r;
            }
        }

        return $result;
    }

    /**
     * @return list<StockReservation>
     */
    public function findAll(?string $status = null, ?string $referenceType = null, ?string $referenceId = null, int $limit = 50, int $offset = 0): array
    {
        $filtered = array_values(array_filter(
            $this->reservations,
            function (StockReservation $r) use ($status, $referenceType, $referenceId): bool {
                if ($status !== null && $r->status->value !== $status) {
                    return false;
                }

                if ($referenceType !== null && $r->referenceType !== $referenceType) {
                    return false;
                }

                return ! ($referenceId !== null && $r->referenceId !== $referenceId);
            }
        ));

        return array_slice($filtered, $offset, $limit);
    }
}
