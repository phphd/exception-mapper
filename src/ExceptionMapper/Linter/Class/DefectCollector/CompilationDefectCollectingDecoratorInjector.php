<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use Psr\Log\LoggerInterface;

/**
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerTransformer<TCompiler>
 */
final class CompilationDefectCollectingDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
        private readonly bool $isRootCall = true,
    ) {
    }

    public function intermediaryMiddleware(): self
    {
        return new self($this->errorReporter, false);
    }

    public function rootMiddleware(): self
    {
        return new self($this->errorReporter, true);
    }

    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($this->isRootCall) {
            return new FaultTolerantExceptionMappingCompiler($compiler->transformed($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->transformed($this);
        }

        return $compiler->transformed($this->rootMiddleware());
    }

    public function __invoke2(ExceptionMappingCompiler $compiler): void
    {


    }

    public function visitObject(
        ExceptionMappingCompiler $objectCompiler,
        ?ExceptionMappingCompiler $innerObjectCompiler = null
    ): ExceptionMappingCompiler {
        if (null !== $innerObjectCompiler) {
            return $objectCompiler;
        }

        return new FaultTolerantExceptionMappingCompiler($objectCompiler, $this->errorReporter);
    }

    public function visitProperty(
        ExceptionMappingCompiler $propertyCompiler,
        ?ExceptionMappingCompiler $innerPropertyCompiler = null
    ): ExceptionMappingCompiler {
        if (null !== $innerPropertyCompiler) {
            return $propertyCompiler;
        }

        return new FaultTolerantExceptionMappingCompiler($propertyCompiler, $this->errorReporter);
    }

    public function visitCascadeProperty(
        ExceptionMappingCompiler $cascadePropertyCompiler,
        ?ExceptionMappingCompiler $innerCascadePropertyCompiler = null
    ): ExceptionMappingCompiler {
        if (null !== $innerCascadePropertyCompiler) {
            return $cascadePropertyCompiler;
        }

        return new FaultTolerantExceptionMappingCompiler($cascadePropertyCompiler, $this->errorReporter);
    }

    public function visitCatch(ExceptionMappingCompiler $catchCompiler, ?ExceptionMappingCompiler $innerCatchCompiler = null): ExceptionMappingCompiler
    {
        if (null !== $innerCatchCompiler) {
            return $catchCompiler;
        }

        return new FaultTolerantExceptionMappingCompiler($catchCompiler, $this->errorReporter);
    }
}
