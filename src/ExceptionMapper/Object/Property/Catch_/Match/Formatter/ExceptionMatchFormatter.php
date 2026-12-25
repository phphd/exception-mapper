<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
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
interface ExceptionMatchFormatter extends ExceptionMatchResultiveFormatter
{
    /**
     * @param ExceptionMatch<covariant TException> $exceptionMatch
     *
     * @return TResult
     */
    public function format(ExceptionMatch $exceptionMatch): mixed;
}
