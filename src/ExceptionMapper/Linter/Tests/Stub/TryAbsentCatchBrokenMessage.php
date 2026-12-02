<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Tests\Stub;

use DivisionByZeroError;
use PhPhD\ExceptionMapper\Object\Property\Catch_;

final class TryAbsentCatchBrokenMessage
{
    /** @psalm-suppress ArgumentTypeCoercion */
    #[Catch_(DivisionByZeroError::class, from: 'isset')] // @phpstan-ignore argument.type (specifically test the case of non-existent origin)
    private ?int $divisor = null;
}
