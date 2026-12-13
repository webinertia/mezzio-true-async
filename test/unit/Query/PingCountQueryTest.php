<?php

declare(strict_types=1);

namespace AppTest\Query;

use App\Query\PingCountQuery;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webware\MessageBus\Query\QueryInterface;

#[CoversClass(PingCountQuery::class)]
final class PingCountQueryTest extends TestCase
{
    #[Test]
    public function itIsAQuery(): void
    {
        static::assertInstanceOf(QueryInterface::class, new PingCountQuery());
    }
}
