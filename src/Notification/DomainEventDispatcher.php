<?php

declare(strict_types=1);

namespace App\Notification;

final readonly class DomainEventDispatcher
{
    /**
     * @param iterable<EventHandlerInterface> $handlers
     */
    public function __construct(
        private iterable $handlers,
    ) {
    }

    public function dispatch(DomainEventInterface $event): void
    {
        // TODO for the candidate:
        // 1. Loop over $this->handlers.
        // 2. Check if the handler supports the given $event
        // 3. Call handle($event) only on matching handlers.
    }
}
