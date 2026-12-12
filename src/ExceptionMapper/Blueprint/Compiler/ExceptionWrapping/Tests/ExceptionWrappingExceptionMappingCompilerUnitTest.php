<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\Tests;

use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Reflector;
use stdClass;

/**
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionWrappingExceptionMappingCompiler
 *
 * @internal
 */
final class ExceptionWrappingExceptionMappingCompilerUnitTest extends TestCase
{
    /** @var ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>>&Stub */
    private ExceptionMappingCompiler&Stub $decoratedCompiler;

    /** @var ExceptionWrappingExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>,ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>>> */
    private ExceptionWrappingExceptionMappingCompiler $compiler;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>>&Stub $decoratedCompiler */
        $decoratedCompiler = self::createStub(ExceptionMappingCompiler::class);
        $this->decoratedCompiler = $decoratedCompiler;

        $this->compiler = new ExceptionWrappingExceptionMappingCompiler($this->decoratedCompiler);
    }

    public function testCompilationFailureIsWrappedByTheDecoratedCompiler(): void
    {
        $reflector = self::reflector();
        $context = self::context();

        $compilerFailure = new LogicException('Mapping compiler failed.');
        $this->compilerThrows($compilerFailure);

        $this->decoratedCompiler
            ->method('wrapException')
            ->willReturnMap([
                [$compilerFailure, $reflector, $context, $wrappedException = self::wrap()],
            ])
        ;
        $this->expectExceptionObject($wrappedException);

        $this->compiler->compile($reflector, $context);
    }

    public function testCompilationResultIsReturned(): void
    {
        $reflector = self::reflector();
        $context = self::context();

        $this->decoratedCompiler
            ->method('compile')
            ->willReturnMap([
                [$reflector, $context, $print = self::print()],
            ])
        ;
        self::assertSame($print, $this->compiler->compile($reflector, $context));
    }

    private static function reflector(): Reflector
    {
        return self::createStub(Reflector::class);
    }

    private static function context(): stdClass
    {
        return new stdClass();
    }

    /** @return ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode> */
    private static function print(): ExceptionMatcherBlueprint
    {
        /** @var Stub&ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode> */
        return self::createStub(ExceptionMatcherBlueprint::class);
    }

    private function compilerThrows(LogicException $compilerFailure): void
    {
        $this->decoratedCompiler->method('compile')->willThrowException($compilerFailure);
    }

    private static function wrap(): ExceptionMappingPrintCompilationFailedException
    {
        return self::createStub(ExceptionMappingPrintCompilationFailedException::class);
    }
}
