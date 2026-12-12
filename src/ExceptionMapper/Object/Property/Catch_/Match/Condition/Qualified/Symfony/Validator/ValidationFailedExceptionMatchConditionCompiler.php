<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator;

use InvalidArgumentException;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionCompiler;
use ReflectionProperty;
use Symfony\Component\Validator\Exception\ValidationFailedException;

use function is_a;

/** @api */
const validated_value = ValidationFailedExceptionMatchCondition::class;

/**
 * @internal
 *
 * @implements MatchConditionCompiler<ValidationFailedException>
 * @implements MatchConditionBlueprint<ValidationFailedException>
 */
final class ValidationFailedExceptionMatchConditionCompiler implements MatchConditionCompiler, MatchConditionBlueprint
{
    public const EXCEPTION_TYPE_GUARANTEE_MESSAGE = 'ValidationFailedExceptionMatchCondition can only be used for ValidationFailedException';

    /** @return MatchConditionBlueprint<ValidationFailedException> */
    public function compile(ReflectionProperty $property, Catch_ $catch): MatchConditionBlueprint
    {
        /** @phpstan-ignore function.alreadyNarrowedType */
        if (!is_a($catch->getExceptionClass(), ValidationFailedException::class, allow_string: true)) {
            throw new InvalidArgumentException(self::EXCEPTION_TYPE_GUARANTEE_MESSAGE);
        }

        return $this;
    }

    public function instantiateFor(ExceptionMatcherNode $node): ValidationFailedExceptionMatchCondition
    {
        return new ValidationFailedExceptionMatchCondition($node->getValue());
    }
}
