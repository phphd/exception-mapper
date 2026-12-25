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
 * @implements ExceptionMatchFormatter<Throwable,TResult>
 */
final class FallingBackExceptionMatchFormatter implements ExceptionMatchFormatter
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatchFormatter<Throwable,?TResult> */
        private readonly ExceptionMatchFormatter $formatter,
        /** @var ExceptionMatchFormatter<Throwable,TResult> */
        private readonly ExceptionMatchFormatter $fallbackFormatter,
    ) {
    }

    /** @return TResult */
    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter->format($exceptionMatch) ?? $this->fallbackFormatter->format($exceptionMatch);
    }
}
