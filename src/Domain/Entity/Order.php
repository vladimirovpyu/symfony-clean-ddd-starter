<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Application\Order\CreateOrder\OrderItemDto;
use App\Domain\Event\OrderPaidEvent;
use DateTimeImmutable;
use DomainException;

class Order
{
    private string $id;
    private string $userId;
    private OrderStatus $status;
    private int $totalAmountInCents;
    /** @var list<array{productId: string, quantity: int, priceInCents: int}> */
    private array $items;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $paidAt = null;

    /** @var list<object> */
    private array $domainEvents = [];

    /**
     * @param list<array{productId: string, quantity: int, priceInCents: int}> $items
     */
    private function __construct(
        string $id,
        string $userId,
        array $items,
        int $totalAmountInCents,
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->items = $items;
        $this->totalAmountInCents = $totalAmountInCents;
        $this->status = OrderStatus::NEW;
        $this->createdAt = new DateTimeImmutable();
    }

    /**
     * @param list<OrderItemDto> $items
     */
    public static function create(string $id, string $userId, array $items): self
    {
        if ($items === []) {
            throw new DomainException('Нельзя создать пустой заказ без товаров.');
        }

        $normalizedItems = [];
        $totalAmount = 0;

        foreach ($items as $item) {
            if ($item->quantity <= 0) {
                throw new DomainException('Количество товара должно быть больше нуля.');
            }
            if ($item->priceInCents < 0) {
                throw new DomainException('Цена товара не может быть отрицательной.');
            }

            $normalizedItems[] = [
                'productId' => $item->productId,
                'quantity' => $item->quantity,
                'priceInCents' => $item->priceInCents,
            ];

            $totalAmount += $item->quantity * $item->priceInCents;
        }

        return new self($id, $userId, $normalizedItems, $totalAmount);
    }

    public function pay(): void
    {
        if ($this->status === OrderStatus::PAID) {
            throw new DomainException('Заказ уже оплачен.');
        }

        if ($this->status === OrderStatus::CANCELLED) {
            throw new DomainException('Нельзя оплатить отменённый заказ.');
        }

        $this->status = OrderStatus::PAID;
        $this->paidAt = new DateTimeImmutable();

        // Фиксируем доменное событие прямо внутри бизнес-метода
        $this->domainEvents[] = new OrderPaidEvent($this->id, $this->userId, $this->totalAmountInCents);
    }

    public function cancel(): void
    {
        if ($this->status === OrderStatus::PAID) {
            throw new DomainException('Нельзя отменить уже оплаченный заказ.');
        }

        if ($this->status === OrderStatus::CANCELLED) {
            throw new DomainException('Заказ уже отменён.');
        }

        $this->status = OrderStatus::CANCELLED;
    }

    /**
     * Достаёт накопленные события и очищает внутренний список (вызывается после flush)
     *
     * @return list<object>
     */
    public function releaseEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];

        return $events;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    public function getTotalAmountInCents(): int
    {
        return $this->totalAmountInCents;
    }

    /**
     * @return list<array{productId: string, quantity: int, priceInCents: int}>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getPaidAt(): ?DateTimeImmutable
    {
        return $this->paidAt;
    }
}
