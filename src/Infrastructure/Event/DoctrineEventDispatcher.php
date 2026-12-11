<?php

declare(strict_types=1);

namespace App\Infrastructure\Event;

use App\Domain\Event\HasDomainEventsInterface;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PostFlushEventArgs;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsDoctrineListener(event: Events::postPersist)]
#[AsDoctrineListener(event: Events::postUpdate)]
#[AsDoctrineListener(event: Events::postFlush)]
final class DoctrineEventDispatcher
{
    /** @var list<HasDomainEventsInterface> */
    private array $entities = [];

    public function __construct(
        private readonly MessageBusInterface $eventBus,
    ) {}

    public function postPersist(PostPersistEventArgs $args): void
    {
        $this->collect($args->getObject());
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $this->collect($args->getObject());
    }

    public function postFlush(PostFlushEventArgs $args): void
    {
        if ($this->entities === []) {
            return;
        }

        $entities = $this->entities;
        $this->entities = [];

        foreach ($entities as $entity) {
            foreach ($entity->releaseEvents() as $event) {
                $this->eventBus->dispatch($event);
            }
        }
    }

    private function collect(object $entity): void
    {
        if ($entity instanceof HasDomainEventsInterface) {
            $this->entities[] = $entity;
        }
    }
}
