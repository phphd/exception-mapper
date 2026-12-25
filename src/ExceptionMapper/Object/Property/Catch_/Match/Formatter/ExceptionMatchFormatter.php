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
 */

// ExceptionMatchRedexFormatter
// ExceptionMatchReductFormatter

interface ExceptionMatchFormatter
{
    /**
     * @param ExceptionMatch<covariant TException> $exceptionMatch
     *
     * @return TResult
     */
    public function format(ExceptionMatch $exceptionMatch): mixed;
}
