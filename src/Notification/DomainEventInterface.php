<?php

declare(strict_types=1);

namespace App\Notification;

interface DomainEventInterface
{
    public function getType(): string;

    /**
     * @return array<string, mixed>
     */
    public function getPayload(): array;
}
