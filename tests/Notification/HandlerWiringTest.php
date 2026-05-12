<?php

declare(strict_types=1);

namespace App\Tests\Notification;

use App\Notification\DomainEventDispatcher;
use App\Notification\LogRecorder;
use App\Notification\SimpleDomainEvent;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class HandlerWiringTest extends KernelTestCase
{
    public function testTaggedHandlersAreInjectedAndRunInPriorityOrder(): void
    {
        self::bootKernel();

        $container = static::getContainer();
        $log = $container->get(LogRecorder::class);
        $log->reset();

        $dispatcher = $container->get(DomainEventDispatcher::class);
        $dispatcher->dispatch(new SimpleDomainEvent('order.created'));

        self::assertSame([
            'audit: would write audit entry for order.created',
            'crm: would sync customer/order details',
            'email: would send order confirmation email',
            'slack: would post marketplace notification for order.created',
        ], $log->records());
    }

    public function testRefundIssuedIsHandledByAuditAndRefundNotificationHandlers(): void
    {
        self::bootKernel();

        $container = static::getContainer();
        $log = $container->get(LogRecorder::class);
        $log->reset();

        $dispatcher = $container->get(DomainEventDispatcher::class);
        $dispatcher->dispatch(new SimpleDomainEvent('refund.issued'));

        self::assertSame([
            'audit: would write audit entry for refund.issued',
            'refund: would notify marketplace team about issued refund',
        ], $log->records());
    }
}
