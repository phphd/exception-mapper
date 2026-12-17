<?php

declare(strict_types=1);

namespace PHPUnit\Framework\Attributes;

use Attribute;

/** @see \PHPUnit\Framework\Attributes\CoversMethod */
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final class CoversMethod
{
    /** @noinspection PhpPropertyOnlyWrittenInspection */
    public function __construct(
        /** @var class-string */
        private readonly string $className,
        /** @var non-empty-string */
        private readonly string $methodName,
    ) {
    }
}
