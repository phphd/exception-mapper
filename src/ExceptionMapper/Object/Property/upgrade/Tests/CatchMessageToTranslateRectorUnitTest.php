<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\upgrade\Tests;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\upgrade\CatchMessageToTranslateRector;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/** @internal */
#[CoversClass(CatchMessageToTranslateRector::class)]
#[RunTestsInSeparateProcesses] // PHPUnit Coverage fails when rector loads its copy of nikic/php-parser
final class CatchMessageToTranslateRectorUnitTest extends AbstractRectorTestCase
{
    public function provideConfigFilePath(): string
    {
        return __DIR__.'/../../../../../../upgrade/2.x.php';
    }

    /** @noinspection PhpUnhandledExceptionInspection */
    public function testMessageIsConvertedToViolationFormat(): void
    {
        $this->doTestFile(__DIR__.'/Fixture/message-to-translate.php.inc');
    }

    /** @noinspection PhpUnhandledExceptionInspection */
    public function testMessageAlongsideFormatterIsReported(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('#[Catch_] (line 7) has both `message:` and `format:`');

        $this->doTestFile(__DIR__.'/Fixture/message-with-formatter.php.inc');
    }
}
