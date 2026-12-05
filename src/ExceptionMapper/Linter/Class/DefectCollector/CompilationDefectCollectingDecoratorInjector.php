<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerWalker;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use Psr\Log\LoggerInterface;
use Traversable;

/** @internal */
final class CompilationDefectCollectingDecoratorInjector implements ExceptionMappingCompilerWalker
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
        private readonly bool $isRootMiddleware = true,
    ) {
    }

    public function intermediaryMiddleware(): self
    {
        return new self($this->errorReporter, false);
    }

    public function rootMiddleware(): self
    {
        return new self($this->errorReporter);
    }

    public function transform(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($this->isRootMiddleware) {
            return new FaultTolerantExceptionMappingCompiler($compiler->withTransformation($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if (!$compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->withTransformation($this->rootMiddleware());
        }

        return $compiler->withTransformation($this);
    }
}
