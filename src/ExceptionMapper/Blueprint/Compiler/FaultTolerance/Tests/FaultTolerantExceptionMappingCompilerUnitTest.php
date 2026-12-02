<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\Tests;

use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Exception\ObjectExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Util\Log\SpyLogger;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use ReflectionClass;
use Reflector;
use stdClass;

/**
 * @covers \PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler
 *
 * @internal
 */
final class FaultTolerantExceptionMappingCompilerUnitTest extends TestCase
{
    /** @var ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>>&Stub */
    private ExceptionMappingCompiler&Stub $decoratedCompiler;

    private SpyLogger $errorReporter;

    /** @var FaultTolerantExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>,ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>>> */
    private FaultTolerantExceptionMappingCompiler $compiler;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode>>&Stub $decoratedCompiler */
        $decoratedCompiler = self::createStub(ExceptionMappingCompiler::class);
        $this->decoratedCompiler = $decoratedCompiler;

        $this->errorReporter = new SpyLogger();
        $this->compiler = new FaultTolerantExceptionMappingCompiler($this->decoratedCompiler, $this->errorReporter);
    }

    public function testCompilationFailurePropagatesUpTheStackWhenErrorReporterIsNotConfigured(): void
    {
        $compilerFailure = new LogicException('Mapping compiler failed.');
        $compilationFailedException = $this->compilerThrows($compilerFailure, $reflector = self::reflector());

        $compiler = new FaultTolerantExceptionMappingCompiler($this->decoratedCompiler, errorReporter: null);

        $this->expectExceptionObject($compilationFailedException);

        $compiler->compile($reflector);
    }

    public function testCompilationFailureIsReportedAndNullIsReturnedWhenErrorReporterIsConfigured(): void
    {
        $compilerFailure = new LogicException('Mapping compiler failed.');
        $compilationFailedException = $this->compilerThrows($compilerFailure, $reflector = self::reflector());

        $null = $this->compiler->compile($reflector);
        self::assertNull($null);

        self::assertSame([[
            'level' => LogLevel::ERROR,
            'message' => 'Exception mapping compilation failed.',
            'context' => [
                'subject_class' => $reflector::class,
                'exception' => $compilationFailedException,
            ],
        ]], $this->errorReporter->flush());
    }

    public function testCompilationResultIsReturned(): void
    {
        $this->compilerReturns($print = self::print());

        self::assertSame($print, $this->compiler->compile(self::reflector()));
        self::assertSame([], $this->errorReporter->flush());
    }

    public function testExtraArgumentsAreForwardedToTheDecoratedCompiler(): void
    {
        $reflector = self::reflector();
        $context = new stdClass();

        $decoratedCompiler = $this->createMock(ExceptionMappingCompiler::class);
        $decoratedCompiler->expects(self::once())->method('compile')->with($reflector, $context);

        $compiler = new FaultTolerantExceptionMappingCompiler($decoratedCompiler, $this->errorReporter);

        $compiler->compile($reflector, $context);
    }

    private static function reflector(): Reflector
    {
        return self::createStub(Reflector::class);
    }

    /** @return ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode> */
    private static function print(): ExceptionMatcherBlueprint
    {
        return self::createStub(ExceptionMatcherBlueprint::class);
    }

    private function compilerThrows(LogicException $compilerFailure, Reflector $reflector): ObjectExceptionMappingPrintCompilationFailedException
    {
        $compilationFailedException = new ObjectExceptionMappingPrintCompilationFailedException(new ReflectionClass(stdClass::class), $compilerFailure);

        $this->decoratedCompiler->method('compile')->willThrowException($compilerFailure);
        $this->decoratedCompiler->method('compilationFailedException')->willReturnMap([
            [$compilerFailure, $reflector, $compilationFailedException],
        ]);

        return $compilationFailedException;
    }

    /** @param ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode> $print */
    private function compilerReturns(ExceptionMatcherBlueprint $print): void
    {
        $this->decoratedCompiler->method('compile')->willReturn($print);
    }
}
