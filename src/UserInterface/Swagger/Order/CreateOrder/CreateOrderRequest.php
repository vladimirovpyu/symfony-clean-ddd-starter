<?php

declare(strict_types=1);

namespace App\UserInterface\Swagger\Order;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateOrderRequest
{
    /**
     * @param list<OrderItemRequest> $items
     */
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        #[OA\Property(example: '550e8400-e29b-41d4-a716-446655440000')]
        public string $userId,

        #[Assert\NotEmpty]
        #[Assert\Valid]
        public array $items,
    ) {}
}

final readonly class OrderItemRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[OA\Property(example: 'prod-101')]
        public string $productId,

        #[Assert\Positive]
        #[OA\Property(example: 2)]
        public int $quantity,
    ) {}
}
