<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use Psr\Log\LoggerInterface;

/** @internal */
final class CompilationDefectCollectingDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
        private readonly bool $isIntermediaryMiddleware = false,
    ) {
    }

    public function intermediaryMiddleware(): self
    {
        return new self($this->errorReporter, true);
    }

    public function rootMiddleware(): self
    {
        return new self($this->errorReporter, false);
    }

    public function transform(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if (!$this->isIntermediaryMiddleware) {
            return new FaultTolerantExceptionMappingCompiler($compiler->withTransformation($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if (!$compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->withTransformation($this->rootMiddleware());
        }

        return $compiler->withTransformation($this);
    }

    public function visitDecorator(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $compiler->withTransformation($this);
    }

    public function visitObjectDecorator(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $compiler->withTransformation($this);
    }

    public function visitObject(ExceptionMappingCompiler $compiler)
    {
        return new FaultTolerantExceptionMappingCompiler($compiler->withTransformation($this->intermediaryMiddleware()), $this->errorReporter);
    }

    public function visitProperty(ExceptionMappingCompiler $compiler, bool $isDecorator): ExceptionMappingCompiler
    {
        return $compiler->withTransformation($this->rootMiddleware());
    }

    public function visitCatch(ExceptionMappingCompiler $compiler, bool $isDecorator): ExceptionMappingCompiler
    {
        return $compiler->withTransformation($this->rootMiddleware());
    }
}
