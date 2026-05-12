<?php

declare(strict_types=1);

namespace App\Tests\Command;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class DispatchDemoCommandTest extends KernelTestCase
{
    public function testDispatchDemoCommandShowsExpectedLogOnlyOutput(): void
    {
        self::bootKernel();

        $application = new Application(self::$kernel);
        $command = $application->find('app:dispatch-demo');

        $tester = new CommandTester($command);
        $tester->execute(['event-type' => 'order.created']);

        $tester->assertCommandIsSuccessful();

        self::assertStringContainsString('Dispatching event: order.created', $tester->getDisplay());
        self::assertStringContainsString('- audit: would write audit entry for order.created', $tester->getDisplay());
        self::assertStringContainsString('- email: would send order confirmation email', $tester->getDisplay());
        self::assertStringContainsString('- slack: would post marketplace notification for order.created', $tester->getDisplay());
        self::assertStringContainsString('- crm: would sync customer/order details', $tester->getDisplay());
    }

    public function testDispatchDemoCommandSupportsRefundIssuedAfterCandidateExtension(): void
    {
        self::bootKernel();

        $application = new Application(self::$kernel);
        $tester = new CommandTester($application->find('app:dispatch-demo'));

        $tester->execute(['event-type' => 'refund.issued']);

        $tester->assertCommandIsSuccessful();

        self::assertStringContainsString('Dispatching event: refund.issued', $tester->getDisplay());
        self::assertStringContainsString('- audit: would write audit entry for refund.issued', $tester->getDisplay());
        self::assertStringContainsString('- refund: would notify marketplace team about issued refund', $tester->getDisplay());
    }

    public function testDispatchDemoCommandRejectsUnknownEventTypes(): void
    {
        self::bootKernel();

        $application = new Application(self::$kernel);
        $tester = new CommandTester($application->find('app:dispatch-demo'));

        $tester->execute(['event-type' => 'customer.deleted']);

        self::assertSame(2, $tester->getStatusCode());
        self::assertStringContainsString('Unknown event type "customer.deleted".', $tester->getDisplay());
        self::assertStringContainsString('Try one of: order.created, invoice.paid, comment.added, refund.issued', $tester->getDisplay());
    }
}
