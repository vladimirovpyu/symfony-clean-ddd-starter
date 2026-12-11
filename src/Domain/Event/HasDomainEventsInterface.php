<?php

declare(strict_types=1);

namespace App\Domain\Event;

interface HasDomainEventsInterface
{
    /**
     * @return list<object>
     */
    public function releaseEvents(): array;
}
