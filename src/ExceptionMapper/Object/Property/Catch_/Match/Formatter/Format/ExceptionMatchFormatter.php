<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use Throwable;

//class ExceptionMatchFormatter_or_ExceptionMatchFormatFormatter

/**
 * @api
 *
 * @template TException of Throwable
 *
 * @template-covariant TResult of mixed
 */
interface ExceptionMatchFormatter /* extends ExceptionMatchFormatFormatter<TException,TResult|ExceptionMatchFormat<TResult>> */
{
    /**
     * @param ExceptionMatch<covariant TException> $exceptionMatch
     *
     * @return TResult|ExceptionMatchFormat<TResult>
     */
    public function format(ExceptionMatch $exceptionMatch): mixed;
}
