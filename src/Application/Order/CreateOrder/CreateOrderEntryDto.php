<?php

declare(strict_types=1);

namespace App\Application\Order\CreateOrder;

final readonly class CreateOrderEntryDto
{
    /**
     * @param list<OrderItemDto> $items
     */
    public function __construct(
        public string $userId,
        public array $items,
    ) {}
}

final readonly class OrderItemDto
{
    public function __construct(
        public string $productId,
        public int $quantity,
        public int $priceInCents,
    ) {}
}
