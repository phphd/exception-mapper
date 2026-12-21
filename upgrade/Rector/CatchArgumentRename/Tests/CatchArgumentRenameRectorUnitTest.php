<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename\Tests;

use PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename\RenameCatchArgumentRector;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/** @internal */
#[CoversClass(RenameCatchArgumentRector::class)]
final class CatchArgumentRenameRectorUnitTest extends AbstractRectorTestCase
{
    public function provideConfigFilePath(): string
    {
        return __DIR__.'/../../../2.0.php';
    }

    /** @noinspection PhpUnhandledExceptionInspection */
    #[DataProvider('renamedArgumentDataProvider')]
    public function testArgumentIsRenamed(string $fixtureFilePath): void
    {
        $this->doTestFile($fixtureFilePath);
    }

    /** @return iterable<string,array{string}> */
    public static function renamedArgumentDataProvider(): iterable
    {
        yield 'when: into if:' => [__DIR__.'/Fixture/when-to-if.php.inc'];

        yield 'condition: into match:' => [__DIR__.'/Fixture/condition-to-match.php.inc'];

        yield 'formatter: into format:' => [__DIR__.'/Fixture/formatter-to-format.php.inc'];
    }
}
