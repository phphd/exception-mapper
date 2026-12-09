<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerPivotNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/** @internal */
final class ObjectEagerExceptionMappingCompilerNodeVisitor implements ExceptionMappingCompilerNodeVisitor
{
    public function __construct(
        private readonly ExceptionMappingCompilerDerivator $derivator,
    ) {
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReferenceNode): ExceptionMappingCompiler
    {
        return $compilerReferenceNode->derivativeOf($this->derivator);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecoratorNode): ExceptionMappingCompiler
    {
        return $compilerDecoratorNode->compiler;
    }

    public function visitPivot(ExceptionMappingCompilerPivotNode $pivotCompilerNode): ExceptionMappingCompiler
    {
        return new ObjectEagerExceptionMappingCompiler($pivotCompilerNode->compiler);
    }
}
