<?php

declare(strict_types=1);

namespace App\Domain\Entity;

enum OrderStatus: string
{
    case NEW = 'new';
    case PAID = 'paid';
    case CANCELLED = 'cancelled';
}
