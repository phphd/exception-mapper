<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatFormatter;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

/** @api */
const embedded_violations = ViolationsEmbeddedExceptionFormatter::class;

/**
 * @internal - use {@see embedded_violations} constant for a class reference instead
 *
 * @implements ExceptionMatchFormatFormatter<ViolationsEmbeddedException|ValidationFailedException,ConstraintViolationListInterface>
 */
final class ViolationsEmbeddedExceptionFormatter implements ExceptionMatchFormatFormatter
{
    /** @param ExceptionMatch<covariant ViolationsEmbeddedException|ValidationFailedException> $exceptionMatch */
    public function format(ExceptionMatch $exceptionMatch): ViolationsEmbeddedExceptionFormat
    {
        return new ViolationsEmbeddedExceptionFormat(
            $exceptionMatch->getException(),
            $exceptionMatch->getNode(),
        );
    }
}
