<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchMessageToTranslate\Tests;

use LogicException;
use PhPhD\ExceptionMapper\Upgrade\Rector\CatchMessageToTranslate\CatchMessageToTranslateRector;
use PHPUnit\Framework\Attributes\CoversClass;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/** @internal */
#[CoversClass(CatchMessageToTranslateRector::class)]
final class CatchMessageToTranslateRectorUnitTest extends AbstractRectorTestCase
{
    public function provideConfigFilePath(): string
    {
        return __DIR__.'/../../../2.0.php';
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
