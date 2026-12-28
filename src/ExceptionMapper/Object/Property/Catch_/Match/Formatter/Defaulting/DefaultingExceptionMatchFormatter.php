<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Defaulting;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 * @template TResult of mixed
 *
 * @implements ExceptionMatchFormatter<TException,TResult>
 */
final class DefaultingExceptionMatchFormatter implements ExceptionMatchFormatter
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatchFormatter<TException,?TResult> */
        private readonly ExceptionMatchFormatter $formatter,
        /** @var ExceptionMatchFormatter<TException,TResult> */
        private readonly ExceptionMatchFormatter $defaultFormatter,
    ) {
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter->format($exceptionMatch) ?? $this->defaultFormatter->format($exceptionMatch);
    }
}
