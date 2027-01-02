<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Defaulting;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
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
        /** @var ExceptionMatchTargetFormatter<TException,?TResult> */
        private readonly ExceptionMatchTargetFormatter $formatter,
        /** @var ExceptionMatchTargetFormatter<TException,TResult> */
        private readonly ExceptionMatchTargetFormatter $defaultFormatter,
    ) {
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter->format($exceptionMatch) ?? $this->defaultFormatter->format($exceptionMatch);
    }
}
