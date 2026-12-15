<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Class;

use InvalidArgumentException;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\PreCompiledMatchConditionBlueprint;
use ReflectionProperty;
use Throwable;

use function is_a;

/**
 * @internal
 *
 * @implements MatchConditionCompiler<Throwable>
 */
final class ExceptionClassMatchConditionCompiler implements MatchConditionCompiler
{
    public const EXCEPTION_TYPE_GUARANTEE_MESSAGE = 'Exception matching can only be performed against classes that implement Throwable';

    /** @return PreCompiledMatchConditionBlueprint<Throwable> */
    public function compile(ReflectionProperty $property, Catch_ $catch): PreCompiledMatchConditionBlueprint
    {
        if (!is_a($exceptionClass = $catch->getExceptionClass(), Throwable::class, allow_string: true)) {
            throw new InvalidArgumentException(self::EXCEPTION_TYPE_GUARANTEE_MESSAGE);
        }

        $condition = new ExceptionClassMatchCondition($exceptionClass);

        return new PreCompiledMatchConditionBlueprint($condition);
    }
}
