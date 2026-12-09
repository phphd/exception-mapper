<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerPivotNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * @internal
 *
 * @template-contravariant TCompiler of ExceptionMappingCompiler
 * @template-covariant TResultCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerNodeVisitor
{
    /**
     * @param ExceptionMappingCompilerReferenceNode<TCompiler> $compilerReference
     *
     * @return TResultCompiler
     */
    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerDecoratorNode<TCompiler> $compilerDecorator
     *
     * @return TResultCompiler
     */
    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerPivotNode<TCompiler> $pivotCompiler
     *
     * @return TResultCompiler
     */
    public function visitPivot(ExceptionMappingCompilerPivotNode $pivotCompiler): ExceptionMappingCompiler;
}
