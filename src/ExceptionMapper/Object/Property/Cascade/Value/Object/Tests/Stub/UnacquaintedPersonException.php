<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Tests\Stub;

use DomainException;

final class UnacquaintedPersonException extends DomainException
{
    public function __construct(
        public readonly string $personName,
    ) {
        parent::__construct();
    }
}
