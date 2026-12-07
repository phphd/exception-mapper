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
            return new FaultTolerantExceptionMappingCompiler($compiler->withTransformation($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->withTransformation($this);
        }

        return $compiler->withTransformation($this->rootMiddleware());
    }
}
