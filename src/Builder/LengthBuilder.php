<?php

declare(strict_types=1);

namespace Yiisoft\Db\Mssql\Builder;

use Yiisoft\Db\Expression\ExpressionBuilderInterface;
use Yiisoft\Db\Expression\ExpressionInterface;
use Yiisoft\Db\Expression\Function\Length;
use Yiisoft\Db\QueryBuilder\QueryBuilderInterface;

use function is_string;

/**
 * Builds SQL `LEN()` function expressions for {@see Length} objects.
 *
 * @implements ExpressionBuilderInterface<Length>
 *
 * @phpstan-import-type ParamsType from \Yiisoft\Db\Connection\ConnectionInterface
 */
final class LengthBuilder implements ExpressionBuilderInterface
{
    public function __construct(private readonly QueryBuilderInterface $queryBuilder) {}

    public function build(ExpressionInterface $expression, array &$params = []): string
    {
        return 'LEN(' . $this->buildOperand($expression->operand, $params) . ')';
    }

    /**
     * Builds an operand expression.
     *
     * @param ParamsType $params
     */
    private function buildOperand(mixed $operand, array &$params): string
    {
        if (is_string($operand)) {
            return $this->queryBuilder->getQuoter()->quoteColumnName($operand);
        }

        return $this->queryBuilder->buildValue($operand, $params);
    }
}
