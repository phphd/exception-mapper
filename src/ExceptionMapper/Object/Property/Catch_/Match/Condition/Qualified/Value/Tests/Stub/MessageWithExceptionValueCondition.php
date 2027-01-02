<?php

/** @noinspection PhpUnused */

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\Tests\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use PhPhD\ExceptionMapper\Object\Try_;

use const PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\exception_value;

#[Try_]
final class MessageWithExceptionValueCondition
{
    #[Catch_(SomeValueException::class, match: exception_value, format: new Violation(message: new Translate('oops')))]
    public string $notMatchedProperty = 'not matched';

    #[Catch_(SomeValueException::class, match: exception_value, format: new Violation(message: new Translate('oops')))]
    public string $matchedProperty = 'matched!';

    #[Catch_(SomeValueException::class, format: new Violation(message: new Translate('oops')))]
    public string $anotherMatchedAsNoCondition = 'whatever';
}
