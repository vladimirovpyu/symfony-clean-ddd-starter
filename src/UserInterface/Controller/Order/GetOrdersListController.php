<?php

declare(strict_types=1);

namespace App\UserInterface\Controller\Order;

use App\Application\Order\GetOrdersList\GetOrdersListHandler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final readonly class GetOrdersListController
{
    public function __construct(
        private GetOrdersListHandler $handler,
    ) {}

    #[Route('/api/orders', name: 'api_orders_list', methods: ['GET'])]
    public function __invoke(Request $request): JsonResponse
    {
        $limit = max(1, min(100, $request->query->getInt('limit', 20)));
        $offset = max(0, $request->query->getInt('offset', 0));

        $orders = $this->handler->handle($limit, $offset);

        return new JsonResponse([
            'items' => $orders,
            'meta' => [
                'limit' => $limit,
                'offset' => $offset,
            ],
        ]);
    }
}
