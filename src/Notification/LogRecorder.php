<?php

declare(strict_types=1);

namespace App\Notification;

use Psr\Log\LoggerInterface;

final class LogRecorder
{
    /**
     * @var list<string>
     */
    private array $records = [];

    public function __construct(
        private readonly LoggerInterface $logger,
    ) {
    }

    /**
     * @param array<string, mixed> $context
     */
    public function info(string $message, array $context = []): void
    {
        $this->records[] = $message;
        $this->logger->info($message, $context);
    }

    /**
     * @return list<string>
     */
    public function records(): array
    {
        return $this->records;
    }

    public function reset(): void
    {
        $this->records = [];
    }
}
