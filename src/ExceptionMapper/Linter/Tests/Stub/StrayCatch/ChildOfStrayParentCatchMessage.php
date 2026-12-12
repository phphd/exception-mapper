<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Tests\Stub\StrayCatch;

use DivisionByZeroError;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Try_;

#[Try_]
final class ChildOfStrayParentCatchMessage extends PrivateParentCatchMessage
{
    #[Catch_(DivisionByZeroError::class)]
    private ?int $childDivisor = null;
}
