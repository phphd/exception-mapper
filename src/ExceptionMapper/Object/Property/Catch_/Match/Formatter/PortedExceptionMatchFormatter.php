<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 * @template TResult
 *
 * @implements ExceptionMatchTargetFormatter<TException,?TResult>
 */
final class PortedExceptionMatchFormatter implements ExceptionMatchTargetFormatter
{
    /** @return null|TResult|ExceptionMatchFormat<TResult> */
    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $exceptionMatch->format();
    }
}
