<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 *
 * @template-covariant TResult of mixed
 *
 * @extends ExceptionMatchFormatter<TException,ExceptionMatchFormat<TResult>
 */
interface ExceptionMatchFormatFormatter extends ExceptionMatchFormatter
{
}
