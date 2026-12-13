<?php

declare(strict_types=1);

namespace App\QueryHandler;

use App\Query\PingCountQuery;
use InvalidArgumentException;
use PhpDb\Adapter\AdapterInterface;
use PhpDb\ResultSet\ResultSetInterface;
use Webware\MessageBus\MessageInterface;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

use function is_array;

final readonly class PingCountHandler implements QueryHandlerInterface
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @throws InvalidArgumentException */
    public function handle(MessageInterface $message): QueryResult
    {
        if (! $message instanceof PingCountQuery) {
            throw new InvalidArgumentException(
                message: 'Expected a ' . PingCountQuery::class . ', got ' . $message::class . '.',
            );
        }

        $result = $this->adapter->query('SELECT COUNT(*) AS total FROM async_ping');
        /** @var mixed $row */
        $row = $result instanceof ResultSetInterface ? $result->current() : null;

        return new QueryResult(
            $message,
            MessageStatus::Success,
            is_array($row) ? (int) ($row['total'] ?? 0) : 0,
        );
    }
}
