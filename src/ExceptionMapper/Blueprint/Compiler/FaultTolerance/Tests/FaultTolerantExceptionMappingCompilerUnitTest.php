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

    public function testReturnsCompilationResult(): void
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
        self::assertSame([], $this->errorReporter->flush());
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
}
