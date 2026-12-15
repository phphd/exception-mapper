<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\Tests;

use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Util\Log\SpyLogger;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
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
        $this->compilerThrows($compilerFailure);

        $compiler = new FaultTolerantExceptionMappingCompiler($this->decoratedCompiler, errorReporter: null);

        $this->expectExceptionObject($compilerFailure);

        $compiler->compile(self::reflector());
    }

    public function testCompilationFailureIsReportedAndNullIsReturnedWhenErrorReporterIsConfigured(): void
    {
        $compilerFailure = new LogicException('Mapping compiler failed.');
        $this->compilerThrows($compilerFailure);

        $null = $this->compiler->compile($reflector = self::reflector());
        self::assertNull($null);

        self::assertSame([[
            'level' => LogLevel::ERROR,
            'message' => 'Exception mapping compilation failed.',
            'context' => [
                'subject_class' => $reflector::class,
                'exception' => $compilerFailure,
            ],
        ]], $this->errorReporter->flush());
    }

    public function testForceFullCompilationFailureIsReportedWhenErrorReporterIsConfigured(): void
    {
        $compilerFailure = new LogicException('Mapping compiler failed.');
        $this->compilerThrows($compilerFailure);

        $this->compiler->forceFullCompilation($print = self::print());

        self::assertSame([[
            'level' => LogLevel::ERROR,
            'message' => 'Exception mapping compilation failed.',
            'context' => [
                'subject_class' => $print::class,
                'exception' => $compilerFailure,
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
        $print = self::print();
        $context = new stdClass();

        $decoratedCompiler = $this->createMock(ExceptionMappingCompiler::class);
        $decoratedCompiler->expects(self::once())->method('compile')->with($reflector, $context);
        $decoratedCompiler->expects(self::once())->method('forceFullCompilation')->with($print, $context);

        $compiler = new FaultTolerantExceptionMappingCompiler($decoratedCompiler, $this->errorReporter);

        $compiler->compile($reflector, $context);
        $compiler->forceFullCompilation($print, $context);
    }

    private static function reflector(): Reflector
    {
        return self::createStub(Reflector::class);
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
        $this->decoratedCompiler->method('forceFullCompilation')->willThrowException($compilerFailure);
    }

    /** @param ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcherNode> $print */
    private function compilerReturns(ExceptionMatcherBlueprint $print): void
    {
        $this->decoratedCompiler->method('compile')->willReturn($print);
    }
}
