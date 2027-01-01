<?php

declare(strict_types=1);

namespace WaffleTests\Commons\Contracts\Queue;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionClassConstant;
use ReflectionMethod;
use ReflectionNamedType;
use Waffle\Commons\Contracts\Queue\QueueConsumerInterface;
use Waffle\Commons\Contracts\Queue\QueueDispatcherInterface;
use WaffleTests\Commons\Contracts\AbstractTestCase;

use function preg_match;
use function str_repeat;

/**
 * The frozen shape of the queue interfaces. An interface carries no code to cover, so the test reads its
 * declarations.
 */
#[CoversNothing]
final class QueueContractsTest extends AbstractTestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function settleMethods(): iterable
    {
        yield 'acknowledge' => ['acknowledge'];
        yield 'release' => ['release'];
    }

    /**
     * A settle tells the worker whether this call settled the delivery or found it settled elsewhere.
     */
    #[DataProvider('settleMethods')]
    public function testASettleReportsWhetherThisCallSettledTheDelivery(string $method): void
    {
        $type = new ReflectionMethod(QueueConsumerInterface::class, $method)->getReturnType();

        static::assertInstanceOf(ReflectionNamedType::class, $type);
        static::assertSame('bool', $type->getName());
        static::assertFalse($type->allowsNull());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function dispatcherConstants(): iterable
    {
        yield 'the default queue' => ['DEFAULT_QUEUE', 'default'];
        yield 'the portable queue name' => ['QUEUE_NAME_PATTERN', '/^[A-Za-z0-9._-]{1,200}$/D'];
    }

    /**
     * No implementation can redefine them, so every driver and every worker reads the same values.
     */
    #[DataProvider('dispatcherConstants')]
    public function testTheDispatcherConstantsAreFinal(string $name, string $value): void
    {
        $constant = new ReflectionClassConstant(QueueDispatcherInterface::class, $name);

        static::assertTrue($constant->isFinal());
        static::assertSame($value, $constant->getValue());
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function queueNames(): iterable
    {
        yield 'the default queue' => ['default', true];
        yield 'letters, digits, dot, underscore and dash' => ['mail.high_priority-2', true];
        yield '200 characters' => [str_repeat('q', 200), true];
        yield 'the empty name' => ['', false];
        yield '201 characters' => [str_repeat('q', 201), false];
        yield 'a colon' => ['mail:high', false];
        yield 'a space' => ['mail high', false];
        yield 'a trailing line feed' => ["mail\n", false];
        yield 'a letter outside ASCII' => ['mél', false];
    }

    #[DataProvider('queueNames')]
    public function testThePortableQueueName(string $queue, bool $portable): void
    {
        static::assertSame($portable, preg_match(QueueDispatcherInterface::QUEUE_NAME_PATTERN, $queue) === 1);
    }
}
