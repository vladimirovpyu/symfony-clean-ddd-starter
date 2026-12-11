<?php

declare(strict_types=1);

namespace App\Application\Order\CreateOrder;

use App\Domain\Entity\Order;
use App\Domain\Entity\OrderItem;
use App\Domain\Repository\OrderRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use DomainException;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler(bus: 'messenger.bus.commands')]
final readonly class CreateOrderHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private OrderRepositoryInterface $orderRepository,
    ) {}

    public function handle(CreateOrderEntryDto $command): string
    {
        // 1. Достаём покупателя и проверяем его право оформлять заказы
        $user = $this->userRepository->findById($command->userId);

        if ($user === null) {
            throw new DomainException('Пользователь не найден.');
        }

        if (!$user->canPlaceOrders()) {
            throw new DomainException('Заблокированный пользователь не может оформлять заказы.');
        }

        // 2. Генерируем ID и создаём богатую сущность заказа (вся логика состава и суммы внутри Order)
        $orderId = Uuid::v7()->toRfc4122();

        $domainItems = array_map(
            static fn(OrderItemDto $item): OrderItem => new OrderItem(
                productId: $item->productId,
                quantity: $item->quantity,
                priceInCents: $item->priceInCents,
            ),
            $command->items,
        );

        $order = Order::create(
            id: $orderId,
            userId: $user->getId(),
            items: $domainItems,
        );

        // 3. Сохраняем заказ (репозиторий вызывает persist + flush)
        $this->orderRepository->save($order);

        return $orderId;
    }
}
