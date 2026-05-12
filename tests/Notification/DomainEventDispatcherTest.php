<?php

declare(strict_types=1);

namespace App\Tests\Notification;

use App\Notification\DomainEventDispatcher;
use App\Notification\DomainEventInterface;
use App\Notification\EventHandlerInterface;
use App\Notification\SimpleDomainEvent;
use PHPUnit\Framework\TestCase;

final class DomainEventDispatcherTest extends TestCase
{
    public function testDispatchCallsOnlyMatchingHandlers(): void
    {
        $event = new SimpleDomainEvent('order.created');

        $matching = new SpyHandler(['order.created']);
        $nonMatching = new SpyHandler(['invoice.paid']);

        $dispatcher = new DomainEventDispatcher([$matching, $nonMatching]);
        $dispatcher->dispatch($event);

        self::assertSame([$event], $matching->handledEvents);
        self::assertSame([], $nonMatching->handledEvents);
    }

    public function testDispatchCallsAllMatchingHandlers(): void
    {
        $event = new SimpleDomainEvent('order.created');

        $first = new SpyHandler(['order.created']);
        $second = new SpyHandler(['order.created']);

        $dispatcher = new DomainEventDispatcher([$first, $second]);
        $dispatcher->dispatch($event);

        self::assertSame([$event], $first->handledEvents);
        self::assertSame([$event], $second->handledEvents);
    }
}

final class SpyHandler implements EventHandlerInterface
{
    /**
     * @var list<DomainEventInterface>
     */
    public array $handledEvents = [];

    /**
     * @param list<string> $supportedTypes
     */
    public function __construct(
        private readonly array $supportedTypes,
    ) {
    }

    public function supports(DomainEventInterface $event): bool
    {
        return in_array($event->getType(), $this->supportedTypes, true);
    }

    public function handle(DomainEventInterface $event): void
    {
        $this->handledEvents[] = $event;
    }
}
