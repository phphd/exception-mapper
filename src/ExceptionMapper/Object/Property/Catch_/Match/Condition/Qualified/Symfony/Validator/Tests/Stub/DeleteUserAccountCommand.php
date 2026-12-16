<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\Tests\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\Tests\ValidatedValueConditionRule;
use PhPhD\ExceptionMapper\Tests\Probe\ProbeOf;
use RuntimeException;

use const PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\validated_value;

final class DeleteUserAccountCommand
{
    /** @psalm-suppress ArgumentTypeCoercion (specifically test the case of missing static analysis) */
    #[ProbeOf(ValidatedValueConditionRule::NonValidationFailedExceptionClassThrows)]
    #[Catch_(RuntimeException::class, match: validated_value)] // @phpstan-ignore argument.type
    private mixed $userId;
}
