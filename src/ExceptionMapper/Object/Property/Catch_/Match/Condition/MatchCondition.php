<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition;

use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 */
interface MatchCondition
{
    /** @param TException $exception */
    public function matches(Throwable $exception): bool;
}
