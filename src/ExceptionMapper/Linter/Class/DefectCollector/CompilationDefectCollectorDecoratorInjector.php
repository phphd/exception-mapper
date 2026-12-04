<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use Psr\Log\LoggerInterface;
use Traversable;

/** @internal */
final class CompilationDefectCollectorDecoratorInjector implements ExceptionMappingCompilerDecoratorInjector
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

    public function injectTo(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($this->isRootMiddleware) {
            return new FaultTolerantExceptionMappingCompiler($compiler->injecting($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if (!$compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->injecting($this->rootMiddleware());
        }

        return $compiler->injecting($this);
    }
}
