<?php

namespace PhPhD\ExceptionMapper\Object\Property\upgrade\Tests\Fixture;

final class WhenToIf
{
    #[\PhPhD\ExceptionalValidation\Capture(\RuntimeException::class, when: [self::class, 'matches'])]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, when: [self::class, 'matches'])]
    public int $catch;
}

?>
-----
<?php

namespace PhPhD\ExceptionMapper\Object\Property\upgrade\Tests\Fixture;

final class WhenToIf
{
    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, if: [self::class, 'matches'])]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, if: [self::class, 'matches'])]
    public int $catch;
}

?>
