<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port\Symfony\Validator\Middleware\Messenger\Tests;

use PhPhD\ExceptionMapper\Connector;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\BundleTestCase;
use PhPhD\ExceptionMapper\Connector\Symfony\Tests\PublicServiceCompilerPass;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port\Symfony\Validator\Middleware\Messenger\ExceptionalValidationMiddleware;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;

/** @internal */
#[CoversClass(Connector\Symfony\PhdExceptionMapperBundle::class)]
#[CoversClass(Connector\Symfony\PhdExceptionMapperExtension::class)]
final class ExceptionalValidationMiddlewareServiceTest extends BundleTestCase
{
    public function testMiddlewareService(): void
    {
        $middleware = self::getContainer()->get('phd_exceptional_validation');

        self::assertInstanceOf(ExceptionalValidationMiddleware::class, $middleware);
    }

    /** @return array<int,CompilerPassInterface> */
    protected static function compilerPasses(): array
    {
        return [new PublicServiceCompilerPass('phd_exceptional_validation')];
    }
}
