<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Upgrade;

use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/** @internal */
#[CoversClass(ExceptionMapperSet::class)]
final class ExceptionMapperSetUnitTest extends TestCase
{
    /** Separated: {@see AbstractRectorTestCase} changes the autoloader, impacting the returned rector/rector version. */
    #[RunInSeparateProcess]
    public function testUpgradeOverMoreThanOneMajorVersionIsRejected(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Upgrade from version 0.9 to 2.x jumps over more than one major version. Upgrade to 1.x first');

        ExceptionMapperSet::fromVersion('0.9');
    }
}
