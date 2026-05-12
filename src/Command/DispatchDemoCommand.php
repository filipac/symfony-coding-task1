<?php

declare(strict_types=1);

namespace App\Command;

use App\Notification\DomainEventDispatcher;
use App\Notification\LogRecorder;
use App\Notification\SimpleDomainEvent;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:dispatch-demo',
    description: 'Dispatches a sample marketplace domain event through the notification dispatcher.',
)]
final class DispatchDemoCommand extends Command
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private const SAMPLE_EVENTS = [
        'order.created' => [
            'orderId' => 1001,
            'customerEmail' => 'customer@example.test',
            'total' => 129.95,
        ],
        'invoice.paid' => [
            'invoiceId' => 'INV-2026-001',
            'amount' => 129.95,
        ],
        'comment.added' => [
            'commentId' => 501,
            'author' => 'buyer@example.test',
        ],
    ];

    public function __construct(
        private readonly DomainEventDispatcher $dispatcher,
        private readonly LogRecorder $log,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('event-type', InputArgument::REQUIRED, sprintf(
            'One of: %s',
            implode(', ', array_keys(self::SAMPLE_EVENTS)),
        ));
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $type = (string) $input->getArgument('event-type');

        if (!array_key_exists($type, self::SAMPLE_EVENTS)) {
            $output->writeln(sprintf('<error>Unknown event type "%s".</error>', $type));
            $output->writeln(sprintf('Try one of: %s', implode(', ', array_keys(self::SAMPLE_EVENTS))));

            return Command::INVALID;
        }

        $this->log->reset();

        $event = new SimpleDomainEvent($type, self::SAMPLE_EVENTS[$type]);
        $output->writeln(sprintf('Dispatching event: %s', $event->getType()));

        $this->dispatcher->dispatch($event);

        $records = $this->log->records();

        if ($records === []) {
            $output->writeln('No handlers ran yet. Implement DomainEventDispatcher::dispatch() to complete the exercise.');

            return Command::SUCCESS;
        }

        foreach ($records as $record) {
            $output->writeln(sprintf('- %s', $record));
        }

        return Command::SUCCESS;
    }
}
