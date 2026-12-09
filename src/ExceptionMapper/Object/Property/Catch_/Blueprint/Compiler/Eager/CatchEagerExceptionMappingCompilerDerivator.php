<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerPivotNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use ReflectionAttribute;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerDerivator<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 */
final class CatchEagerExceptionMappingCompilerDerivator implements ExceptionMappingCompilerDerivator, ExceptionMappingCompilerNodeVisitor
{
    /** @deprecated  */
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->derivativeOf($this);
        }

        Assert::isInstanceOf($compiler, CatchExceptionMappingCompiler::class);

        return new CatchEagerExceptionMappingCompiler($compiler);
    }

    public function deriveFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitCatch(new ExceptionMappingCompilerReferenceNode($compiler));
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        return $catchCompiler->accept($this);
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitProperty() method');
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCascadeProperty() method');
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReferenceNode): ExceptionMappingCompiler
    {
        return $compilerReferenceNode->derivativeOf($this);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecoratorNode): ExceptionMappingCompiler
    {
        return $compilerDecoratorNode->compiler;
    }

    public function visitPivot(ExceptionMappingCompilerPivotNode $pivotCompilerNode): ExceptionMappingCompiler
    {
        return new CatchEagerExceptionMappingCompiler($pivotCompilerNode->compiler);
    }
}
