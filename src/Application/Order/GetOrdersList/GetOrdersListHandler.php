<?php

declare(strict_types=1);

namespace App\Application\Order\GetOrdersList;

use Doctrine\DBAL\Connection;

final readonly class GetOrdersListHandler
{
    public function __construct(
        private Connection $connection,
    ) {}

    /**
     * @return list<OrderListItemDto>
     */
    public function handle(int $limit = 20, int $offset = 0): array
    {
        $sql = <<<'SQL'
            SELECT 
                o.id,
                o.user_id,
                u.email AS user_email,
                o.status,
                o.total_amount_in_cents,
                o.created_at,
                o.paid_at
            FROM orders o
            INNER JOIN users u ON u.id = o.user_id
            ORDER BY o.created_at DESC
            LIMIT :limit OFFSET :offset
        SQL;

        $rows = $this->connection->fetchAllAssociative(
            query: $sql,
            params: [
                'limit' => $limit,
                'offset' => $offset,
            ],
            types: [
                'limit' => \Doctrine\DBAL\ParameterType::INTEGER,
                'offset' => \Doctrine\DBAL\ParameterType::INTEGER,
            ],
        );

        return array_map(
            static fn(array $row): OrderListItemDto => new OrderListItemDto(
                id: (string) $row['id'],
                userId: (string) $row['user_id'],
                userEmail: (string) $row['user_email'],
                status: (string) $row['status'],
                totalAmountInCents: (int) $row['total_amount_in_cents'],
                createdAt: (string) $row['created_at'],
                paidAt: $row['paid_at'] !== null ? (string) $row['paid_at'] : null,
            ),
            $rows,
        );
    }
}
