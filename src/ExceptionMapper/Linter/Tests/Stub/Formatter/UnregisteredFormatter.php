<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Tests\Stub\Formatter;

use DivisionByZeroError;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;

/** @implements ExceptionMatchTargetFormatter<DivisionByZeroError,array{}> */
final class UnregisteredFormatter implements ExceptionMatchTargetFormatter
{
    /** @return array{} */
    public function format(ExceptionMatch $exceptionMatch): array
    {
        return [];
    }
}
