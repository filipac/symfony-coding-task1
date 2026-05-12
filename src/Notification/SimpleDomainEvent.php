<?php

declare(strict_types=1);

namespace App\Notification;

final readonly class SimpleDomainEvent implements DomainEventInterface
{
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        private string $type,
        private array $payload = [],
    ) {
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPayload(): array
    {
        return $this->payload;
    }
}
