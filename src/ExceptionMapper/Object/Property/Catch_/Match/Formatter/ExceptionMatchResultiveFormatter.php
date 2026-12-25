<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @template-covariant TResult of mixed
 */
interface ExceptionMatchResultiveFormatter
{
    /**
     * @param ExceptionMatch<covariant TException> $exceptionMatch
     *
     * @return TResult|ExceptionMatchFormat<TResult>
     */
    public function format(ExceptionMatch $exceptionMatch): mixed;
}
