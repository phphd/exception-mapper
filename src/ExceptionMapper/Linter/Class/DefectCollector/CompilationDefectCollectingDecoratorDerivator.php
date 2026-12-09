<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Node\ExceptionMappingCompilerNode;
use Psr\Log\LoggerInterface;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerDerivator<TCompiler>
 */
final class CompilationDefectCollectingDecoratorDerivator implements ExceptionMappingCompilerDerivator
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
            return new FaultTolerantExceptionMappingCompiler($compiler->derivativeOf($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->derivativeOf($this);
        }

        return $compiler->derivativeOf($this->rootMiddleware());
    }

    public function derive(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitObject(ExceptionMappingCompilerNode::reference($compiler));
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        if (!$objectCompiler->isReference()) {
            return $objectCompiler->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler(
            // Deriving down: wrapping property compiler
            $objectCompiler->getCompiler()->derivativeOf($this),
            $this->errorReporter,
        );
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        if (!$propertyCompiler->isReference()) {
            return $propertyCompiler->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler(
            // Deriving down: wrapping catch compiler
            $propertyCompiler->getCompiler()->derivativeOf($this),
            $this->errorReporter,
        );
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        Assert::true($cascadePropertyCompiler->isReference());

        return new FaultTolerantExceptionMappingCompiler(
            $cascadePropertyCompiler->getCompiler(), // not following the reference down
            $this->errorReporter,
        );
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        Assert::true($catchCompiler->isReference());

        return new FaultTolerantExceptionMappingCompiler(
            $catchCompiler->getCompiler(), // not following the reference down
            $this->errorReporter,
        );
    }
}
