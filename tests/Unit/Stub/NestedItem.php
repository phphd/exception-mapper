<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Tests\Unit\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use PhPhD\ExceptionMapper\Object\Try_;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\NestedItemMatchedException;

#[Try_]
final class NestedItem
{
    public function __construct(
        #[Catch_(NestedItemMatchedException::class, if: [self::class, 'matchesValue'], format: new Violation(message: new Translate('oops')))]
        private readonly int $property,
    ) {
    }

    /** @api */
    public function matchesValue(NestedItemMatchedException $exception): bool
    {
        return $exception->getCode() === $this->property;
    }
}
