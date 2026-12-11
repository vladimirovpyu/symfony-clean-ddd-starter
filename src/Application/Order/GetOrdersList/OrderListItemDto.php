<?php

declare(strict_types=1);

namespace App\Application\Order\GetOrdersList;

final readonly class OrderListItemDto
{
    public function __construct(
        public string $id,
        public string $userId,
        public string $userEmail,
        public string $status,
        public int $totalAmountInCents,
        public string $createdAt,
        public ?string $paidAt,
    ) {}
}
