<?php

/** @noinspection PhpPropertyOnlyWrittenInspection */

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Tests\Unit\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\AnException;

final class MessageWithNoTryAttribute
{
    private ?int $noCatchMapping = null;

    public function __construct(
        #[Catch_(AnException::class, format: new Violation(message: new Translate('not matched')))]
        private readonly int $property,
    ) {
    }
}
