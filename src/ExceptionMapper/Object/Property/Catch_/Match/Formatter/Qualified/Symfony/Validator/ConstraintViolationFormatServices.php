<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator;

use Closure;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;

/** @api */
final class ConstraintViolationFormatServices implements ExceptionMatchFormatServices
{
    public function __construct(
        /** @var ?Closure(string,?int,array<array-key,mixed>,?string):string */
        public readonly ?Closure $translate = null,
    ) {
    }
}
