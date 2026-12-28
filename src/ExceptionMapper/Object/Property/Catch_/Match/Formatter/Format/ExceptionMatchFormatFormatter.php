<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchResultiveFormatter;
use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 *
 * @template-covariant TResult of mixed
 *
 * @extends ExceptionMatchResultiveFormatter<TException,TResult>
 */
interface ExceptionMatchFormatFormatter extends ExceptionMatchResultiveFormatter
{
    /**
     * @param ExceptionMatch<covariant TException> $exceptionMatch
     *
     * @return ExceptionMatchFormat<TResult>
     */
    public function format(ExceptionMatch $exceptionMatch): mixed;
}
