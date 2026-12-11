<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use ReflectionProperty;
use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 */
interface MatchConditionCompiler
{
    /**
     * @param Catch_<TException,TException> $catch
     *
     * @return ?MatchConditionBlueprint<TException>
     */
    public function compile(ReflectionProperty $property, Catch_ $catch): ?MatchConditionBlueprint;
}
