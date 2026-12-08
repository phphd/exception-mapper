<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerNode;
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

    public function visitObject(ExceptionMappingCompilerNode $objectNode): ExceptionMappingCompiler
    {
        if ($objectNode->isDecorator()) {
            return $objectNode->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler($objectNode->getCompiler(), $this->errorReporter);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyNode): ExceptionMappingCompiler
    {
        if ($propertyNode->isDecorator()) {
            return $propertyNode->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler($propertyNode->getCompiler(), $this->errorReporter);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyNode): ExceptionMappingCompiler
    {
        if ($cascadePropertyNode->isDecorator()) {
            return $cascadePropertyNode->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler($cascadePropertyNode->getCompiler(), $this->errorReporter);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchNode): ExceptionMappingCompiler
    {
        if ($catchNode->isDecorator()) {
            return $catchNode->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler($catchNode->getCompiler(), $this->errorReporter);
    }
}
