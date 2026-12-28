<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Defaulting;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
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
        /** @var ExceptionMatchNormalizedFormatter<TException,?TResult> */
        private readonly ExceptionMatchNormalizedFormatter $formatter,
        /** @var ExceptionMatchNormalizedFormatter<TException,TResult> */
        private readonly ExceptionMatchNormalizedFormatter $defaultFormatter,
    ) {
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter->format($exceptionMatch) ?? $this->defaultFormatter->format($exceptionMatch);
    }
}
