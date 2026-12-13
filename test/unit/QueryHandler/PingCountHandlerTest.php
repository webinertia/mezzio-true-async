<?php

declare(strict_types=1);

namespace AppTest\QueryHandler;

use App\Query\PingCountQuery;
use App\QueryHandler\PingCountHandler;
use InvalidArgumentException;
use PhpDb\Adapter\AdapterInterface;
use PhpDb\ResultSet\ResultSetInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webware\MessageBus\MessageInterface;

#[CoversClass(PingCountHandler::class)]
final class PingCountHandlerTest extends TestCase
{
    private static function handler(mixed $row): PingCountHandler
    {
        $result = self::createStub(ResultSetInterface::class);
        $result->method('current')->willReturn($row);

        $adapter = self::createStub(AdapterInterface::class);
        $adapter->method('query')->willReturn($result);

        return new PingCountHandler(
            adapter: $adapter,
        );
    }

    #[Test]
    public function anUnexpectedRowYieldsZero(): void
    {
        static::assertSame(
            0,
            self::handler(
                row: null,
            )
                ->handle(new PingCountQuery())
                ->getResult(),
        );
    }

    #[Test]
    public function aRowWithoutATotalYieldsZero(): void
    {
        static::assertSame(
            0,
            self::handler(
                row: [],
            )
                ->handle(new PingCountQuery())
                ->getResult(),
        );
    }

    #[Test]
    public function itRejectsAMessageItDoesNotHandle(): void
    {
        $message = $this->createStub(MessageInterface::class);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Expected a ' . PingCountQuery::class . ', got ' . $message::class . '.',
        );

        self::handler(
            row: ['total' => 1],
        )->handle($message);
    }

    #[Test]
    public function itReturnsTheCountedRows(): void
    {
        static::assertSame(
            9,
            self::handler(
                row: ['total' => '9'],
            )
                ->handle(new PingCountQuery())
                ->getResult(),
        );
    }
}
