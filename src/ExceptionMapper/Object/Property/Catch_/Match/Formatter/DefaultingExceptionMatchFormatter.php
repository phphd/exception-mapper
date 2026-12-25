<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use Throwable;

/**
 * @internal
 *
 * @template TResult of mixed
 *
 * @implements ExceptionMatchResultiveFormatter<Throwable,TResult>
 */
final class DefaultingExceptionMatchFormatter implements ExceptionMatchResultiveFormatter
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatchResultiveFormatter<Throwable,TResult> */
        private readonly ExceptionMatchResultiveFormatter $formatter,
        /** @var ExceptionMatchResultiveFormatter<Throwable,TResult> */
        private readonly ExceptionMatchResultiveFormatter $defaultFormatter,
    ) {
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter->format($exceptionMatch) ?? $this->defaultFormatter->format($exceptionMatch);
    }
}
