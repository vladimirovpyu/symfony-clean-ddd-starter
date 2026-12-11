<?php

declare(strict_types=1);

namespace App\UserInterface\Controller\Order;

use App\Application\Order\CreateOrder\CreateOrderHandler;
use App\UserInterface\Swagger\Order\CreateOrderRequest;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Orders')]
    final readonly class CreateOrderController
{
    public function __construct(
        private CreateOrderHandler $handler,
    ) {}

    #[Route('/api/orders', name: 'api_orders_create', methods: ['POST'])]
    #[OA\Post(
        summary: 'Создать новый заказ',
        responses: [
        new OA\Response(response: Response::HTTP_CREATED, description: 'Заказ успешно создан'),
        new OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'Ошибка валидации'),
        ]
    )]
    public function __invoke(#[MapRequestPayload] CreateOrderRequest $request): JsonResponse
    {
        $command = new CreateOrderCommand(
            userId: $request->userId,
            items: array_map(
                static fn($item) => new OrderItemDto($item->productId, $item->quantity),
                $request->items,
            ),
        );

        $orderId = $this->handler->handle($command);

        return new JsonResponse(
            data: ['id' => $orderId],
            status: Response::HTTP_CREATED,
        );
    }
}
