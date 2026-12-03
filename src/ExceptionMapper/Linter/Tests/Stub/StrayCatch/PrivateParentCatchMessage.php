<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Tests\Stub\StrayCatch;

use DivisionByZeroError;
use PhPhD\ExceptionMapper\Object\Property\Catch_;

/** @psalm-suppress ClassMustBeFinal deliberately extensible - the child inherits its private property */
class PrivateParentCatchMessage
{
    #[Catch_(DivisionByZeroError::class)]
    private ?int $parentDivisor = null;
}
