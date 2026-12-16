<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Uid\Tests\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Uid\Tests\UidValueMatchConditionCompilerUnitTest;
use RuntimeException;
use Symfony\Component\Uid\Exception\InvalidArgumentException as InvalidUidException;

use const PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Uid\uid_value;

final class CancelOrderCommand
{
    /** @see UidValueMatchConditionCompilerUnitTest::testCompilesWhenPropertyTypeCoversString() */
    #[Catch_(InvalidUidException::class, match: uid_value)] // a legacy auto-increment id or UUID
    private int|string $orderId;

    /** @see UidValueMatchConditionCompilerUnitTest::testThrowsWhenPropertyTypeDoesNotCoverString() */
    #[Catch_(InvalidUidException::class, match: uid_value)]
    private int $legacyOrderId;

    /** @see UidValueMatchConditionCompilerUnitTest::testThrowsWhenMatchConditionUsesNonInvalidUidExceptionClass() */
    /** @psalm-suppress InvalidArgument (specifically test the case of missing static analysis) */
    #[Catch_(RuntimeException::class, match: uid_value)] // @phpstan-ignore argument.type
    private mixed $customerId;
}
