<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\upgrade\Tests;

use PhPhD\ExceptionMapper\Object\Property\upgrade\RenameCatchArgumentRector;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/** @internal */
#[CoversClass(RenameCatchArgumentRector::class)]
#[RunTestsInSeparateProcesses] // PHPUnit Coverage fails when rector loads its copy of nikic/php-parser
final class CatchArgumentRenameRectorUnitTest extends AbstractRectorTestCase
{
    public function provideConfigFilePath(): string
    {
        return __DIR__.'/../../../../../../upgrade/2.x.php';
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
