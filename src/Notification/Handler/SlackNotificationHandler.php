<?php

declare(strict_types=1);

namespace App\Notification\Handler;

use App\Notification\DomainEventInterface;
use App\Notification\EventHandlerInterface;
use App\Notification\LogRecorder;

final readonly class SlackNotificationHandler implements EventHandlerInterface
{
    public function __construct(
        private LogRecorder $log,
    ) {
    }

    public function supports(DomainEventInterface $event): bool
    {
        return in_array($event->getType(), ['order.created', 'invoice.paid'], true);
    }

    public function handle(DomainEventInterface $event): void
    {
        $this->log->info(sprintf('slack: would post marketplace notification for %s', $event->getType()), [
            'payload' => $event->getPayload(),
        ]);
    }
}
