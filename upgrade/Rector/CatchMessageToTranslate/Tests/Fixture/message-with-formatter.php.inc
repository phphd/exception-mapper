<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchMessageToTranslate\Tests\Fixture;

final class MessageWithFormatter
{
    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, message: 'oops', formatter: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormatter::class)]
    public int $formatter;
}
