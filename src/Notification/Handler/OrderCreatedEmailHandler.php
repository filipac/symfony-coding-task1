<?php

declare(strict_types=1);

namespace App\Notification\Handler;

use App\Notification\DomainEventInterface;
use App\Notification\EventHandlerInterface;
use App\Notification\LogRecorder;

final readonly class OrderCreatedEmailHandler implements EventHandlerInterface
{
    public function __construct(
        private LogRecorder $log,
    ) {
    }

    public function supports(DomainEventInterface $event): bool
    {
        return $event->getType() === 'order.created';
    }

    public function handle(DomainEventInterface $event): void
    {
        $this->log->info('email: would send order confirmation email', [
            'payload' => $event->getPayload(),
        ]);
    }
}
