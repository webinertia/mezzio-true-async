<?php

declare(strict_types=1);

namespace App\QueryHandler;

use App\Query\PingCountQuery;
use PhpDb\Adapter\AdapterInterface;
use PhpDb\Sql\Exception\InvalidArgumentException;
use PhpDb\Sql\Exception\RuntimeException;
use PhpDb\Sql\Expression;
use PhpDb\Sql\Sql;
use Psl\Type;
use Psl\Type\Exception\AssertException;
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

    /**
     * @throws AssertException
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function handle(MessageInterface $message): QueryResult
    {
        Type\instance_of(PingCountQuery::class)->assert($message);

        $sql    = new Sql($this->adapter, 'async_ping');
        $select = $sql->select()->columns(['total' => new Expression('COUNT(*)')]);

        /** @var mixed $row */
        $row = $sql->prepareStatementForSqlObject($select)->execute()?->current();

        return new QueryResult(
            $message,
            MessageStatus::Success,
            is_array($row) ? (int) ($row['total'] ?? 0) : 0,
        );
    }
}
