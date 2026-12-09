<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerPivotNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Psr\Log\LoggerInterface;
use Reflector;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerDerivator<TCompiler>
 */
final class CompilationDefectCollectingDecoratorDerivator implements ExceptionMappingCompilerDerivator, ExceptionMappingCompilerNodeVisitor
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
        private readonly bool $isRootCall = true,
    ) {
    }

    /** @deprecated  */
    public function intermediaryMiddleware(): self
    {
        return new self($this->errorReporter, false);
    }

    /** @deprecated  */
    public function rootMiddleware(): self
    {
        return new self($this->errorReporter, true);
    }

    /** @deprecated  */
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($this->isRootCall) {
            return $this->faultTolerant($compiler->derivativeOf($this->intermediaryMiddleware()));
        }

        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->derivativeOf($this);
        }

        return $compiler->derivativeOf($this->rootMiddleware());
    }

    public function deriveFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitObject(new ExceptionMappingCompilerReferenceNode($compiler));
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        return $objectCompiler->accept($this);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        return $propertyCompiler->accept($this);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($cascadePropertyCompiler, ExceptionMappingCompilerReferenceNode::class);

        return $this->faultTolerant($cascadePropertyCompiler->compiler); // not deriving the referenced compiler
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($catchCompiler, ExceptionMappingCompilerReferenceNode::class);

        return $this->faultTolerant($catchCompiler->compiler); // not deriving the referenced compiler
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReferenceNode): ExceptionMappingCompiler
    {
        // Deriving the referenced compiler:
        // Adding fault-tolerance to the inner (property and catch) compilers.
        $derivedNode = $compilerReferenceNode->derivativeOf($this);

        return $this->faultTolerant($derivedNode);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecoratorNode): ExceptionMappingCompiler
    {
        return $compilerDecoratorNode->compiler;
    }

    public function visitPivot(ExceptionMappingCompilerPivotNode $pivotCompilerNode): ExceptionMappingCompiler
    {
        return $pivotCompilerNode->compiler;
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return FaultTolerantExceptionMappingCompiler<TReflector,TPrint,ExceptionMappingCompiler<TReflector,TPrint>>
     */
    private function faultTolerant(ExceptionMappingCompiler $compiler): FaultTolerantExceptionMappingCompiler
    {
        return new FaultTolerantExceptionMappingCompiler($compiler, $this->errorReporter);
    }
}
