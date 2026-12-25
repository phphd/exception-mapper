<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use Throwable;

/**
 * @internal
 *
 * @template TResult
 *
 * @implements ExceptionMatchFormatter<Throwable,?TResult>
 */
final class PortedExceptionMatchFormatter implements ExceptionMatchFormatter
{
    /** @return ?TResult */
    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $exceptionMatch->format();
    }
}
