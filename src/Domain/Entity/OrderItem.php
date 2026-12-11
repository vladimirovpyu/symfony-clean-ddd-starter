<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use DomainException;

final readonly class OrderItem
{
    public function __construct(
        public string $productId,
        public int $quantity,
        public int $priceInCents,
    ) {
        if (trim($productId) === '') {
            throw new DomainException('ID товара не может быть пустым.');
        }

        if ($quantity <= 0) {
            throw new DomainException('Количество товара должно быть больше нуля.');
        }

        if ($priceInCents < 0) {
            throw new DomainException('Цена товара не может быть отрицательной.');
        }
    }

    public function getTotalInCents(): int
    {
        return $this->quantity * $this->priceInCents;
    }
}
