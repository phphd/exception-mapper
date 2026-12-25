<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchMessageToTranslate\Tests\Fixture;

final class MessageToTranslate
{
    #[\PhPhD\ExceptionalValidation\Capture(\RuntimeException::class, message: 'oops')]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, message: 'oops')]
    public int $catch;
}

?>
-----
<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchMessageToTranslate\Tests\Fixture;

final class MessageToTranslate
{
    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, format: new \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation(message: new \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate('oops')))]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, format: new \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation(message: new \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate('oops')))]
    public int $catch;
}

?>
