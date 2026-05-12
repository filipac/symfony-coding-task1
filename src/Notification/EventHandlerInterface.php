<?php

declare(strict_types=1);

namespace App\Notification;

interface EventHandlerInterface
{
    public function supports(DomainEventInterface $event): bool;

    public function handle(DomainEventInterface $event): void;
}
