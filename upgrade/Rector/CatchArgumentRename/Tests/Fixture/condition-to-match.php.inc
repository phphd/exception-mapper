<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename\Tests\Fixture;

final class ConditionToMatch
{
    #[\PhPhD\ExceptionalValidation\Capture(\RuntimeException::class, condition: \PhPhD\ExceptionalValidation\Model\Condition\Value\ValueExceptionMatchCondition::class)]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, condition: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\ExceptionValueMatchCondition::class)]
    public int $catch;
}

?>
-----
<?php

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename\Tests\Fixture;

final class ConditionToMatch
{
    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, match: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\ExceptionValueMatchCondition::class)]
    public int $capture;

    #[\PhPhD\ExceptionMapper\Object\Property\Catch_(\RuntimeException::class, match: \PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\ExceptionValueMatchCondition::class)]
    public int $catch;
}

?>
