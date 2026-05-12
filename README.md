# Symfony Practical Interview: Event-Based Notification Dispatcher

This is a small Symfony exercise for testing service design, dependency injection, event-driven thinking, extensibility, and testing habits.

The app is intentionally a tests-first starter. The console command and sample handlers are already wired, but `DomainEventDispatcher::dispatch()` is incomplete. The candidate should make the tests and demo command pass without adding real email, Slack, CRM, or audit drivers.

## Scenario

You are building a marketplace module. Different domain events can happen:

- `order.created`
- `invoice.paid`
- `comment.added`

Each event may trigger one or more notification handlers:

- email
- Slack
- audit log
- CRM sync

Design a Symfony-friendly notification dispatcher that routes events to the correct handlers.

## Required Tasks

1. Implement `App\Notification\DomainEventDispatcher::dispatch()`.
2. Use the injected iterable of `EventHandlerInterface` services.
3. For each registered handler, check whether it supports the given event.
4. Execute only the handlers that support the event.
5. Make sure multiple matching handlers all run.
6. Keep handlers registered through Symfony DI/tags, not through hardcoded switches or manual `new Handler()` calls.
7. Keep all side effects log-only. Do not configure or call real email, Slack, CRM, or audit integrations.

## Extension Requirement

After the dispatcher works, extend the module with a new marketplace event:

- `refund.issued`

Requirements:

1. Add `refund.issued` as a runnable demo event.
2. Add realistic sample payload data for the command.
3. Make the audit handler cover this event.
4. Add a log-only refund notification handler.
5. Register the new handler through Symfony DI/tags.
6. Keep audit output before refund notification output.
7. Make the related tests pass without hardcoding `refund.issued` routing in the dispatcher.

## Run the Demo Command

Install dependencies if needed:

```bash
composer install
```

Run one of the sample events:

```bash
php bin/console app:dispatch-demo order.created
php bin/console app:dispatch-demo invoice.paid
php bin/console app:dispatch-demo comment.added
php bin/console app:dispatch-demo refund.issued
```

Composer shortcuts are also available:

```bash
composer demo:order
composer demo:invoice
composer demo:comment
composer demo:refund
```

Before the dispatcher is implemented, the command will run but no handlers will execute:

```text
Dispatching event: order.created
No handlers ran yet. Implement DomainEventDispatcher::dispatch() to complete the exercise.
```

After the dispatcher is implemented, `order.created` should produce log-only output like:

```text
Dispatching event: order.created
- audit: would write audit entry for order.created
- crm: would sync customer/order details
- email: would send order confirmation email
- slack: would post marketplace notification for order.created
```

After the extension requirement is implemented, `refund.issued` should produce:

```text
Dispatching event: refund.issued
- audit: would write audit entry for refund.issued
- refund: would notify marketplace team about issued refund
```

Unknown events should be rejected:

```bash
php bin/console app:dispatch-demo customer.deleted
```

Expected output:

```text
Unknown event type "customer.deleted".
Try one of: order.created, invoice.paid, comment.added, refund.issued
```

## Run the Tests

```bash
php bin/phpunit
```

Or use the Composer scripts:

```bash
composer test
composer test:unit
composer test:wiring
composer test:command
```

The tests define the expected candidate solution:

- `DomainEventDispatcherTest` validates the unit behavior of the dispatcher.
- `HandlerWiringTest` validates Symfony tagged-service wiring and priority ordering.
- `DispatchDemoCommandTest` validates the runnable command output.

At the start of the exercise, tests that depend on `dispatch()` are expected to fail. They should pass after the candidate implements the dispatcher.

For a quick local check after making changes:

```bash
composer check
```

`composer check` runs YAML linting and then the full test suite. It is expected to fail before `DomainEventDispatcher::dispatch()` is implemented.

## Symfony Wiring

Handlers implement:

```php
interface EventHandlerInterface
{
    public function supports(DomainEventInterface $event): bool;
    public function handle(DomainEventInterface $event): void;
}
```

Handlers are tagged as `app.event_handler` in `config/services.yaml`, and the dispatcher receives them through a tagged iterator:

```yaml
App\Notification\DomainEventDispatcher:
    arguments:
        $handlers: !tagged_iterator app.event_handler
```

You can inspect the registered handlers with:

```bash
php bin/console debug:container --tag=app.event_handler
```

Or:

```bash
composer debug:handlers
```

## Interview Twists

After 10-15 minutes, add this requirement:

> Audit handlers must run before notification handlers.

Preferred Symfony direction: use tag priority, for example:

```yaml
App\Notification\Handler\AuditLogHandler:
    tags:
        - { name: 'app.event_handler', priority: 100 }
```

A senior candidate should be able to explain why framework-level priority can be better than adding `getPriority()` to the domain handler interface.

Then ask:

> Some handlers should be async and some sync. How would you change this design?

Expected discussion points:

- Symfony Messenger
- routing certain messages to transports
- retry strategy
- failed transport
- idempotency keys or event IDs
- avoiding duplicate processing
- deciding whether the custom dispatcher still adds value

## Failure Handling Discussion

Ask:

> If email sending fails but audit logging succeeds, what happens?

Good answers discuss:

- business criticality
- isolating handler failures where appropriate
- logging and monitoring failures
- async retries for recoverable integrations
- idempotency for retry-safe handlers
- when one failure should stop the whole dispatch

## Evaluation Notes

Strong signals:

- clean interfaces
- constructor injection
- tagged services / tagged iterators
- no service locator abuse
- no hardcoded event switch in the dispatcher
- understands Messenger trade-offs
- discusses retries, idempotency, and observability
- writes or explains focused tests

Red flags:

- manually instantiating handlers
- hardcoded routing table in the dispatcher
- real external drivers in the interview starter
- no failure strategy
- treats async as "just queue it"
- cannot explain duplicate processing risks
