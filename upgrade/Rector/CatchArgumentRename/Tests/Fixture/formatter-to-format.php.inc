<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename\Tests\Fixture;

final class FormatterToFormat
{
    #[\PhPhD\ExceptionalValidation\Capture(\RuntimeException::class, formatter: \PhPhD\ExceptionalValidation\Formatter\ViolationListExceptionFormatter::class)]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, formatter: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormatter::class)]
    public int $catch;
}

?>
-----
<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename\Tests\Fixture;

final class FormatterToFormat
{
    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, format: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormatter::class)]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, format: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormatter::class)]
    public int $catch;
}

?>
