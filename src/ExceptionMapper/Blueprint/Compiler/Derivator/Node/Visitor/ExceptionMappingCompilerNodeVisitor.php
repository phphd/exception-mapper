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
 * @template-covariant TResult of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerNodeVisitor
{
    /**
     * @param ExceptionMappingCompilerReferenceNode<TCompiler> $compilerReferenceNode
     *
     * @return TResult
     */
    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReferenceNode): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerDecoratorNode<TCompiler> $compilerDecoratorNode
     *
     * @return TResult
     */
    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecoratorNode): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerPivotNode<TCompiler> $pivotCompilerNode
     *
     * @return TResult
     */
    public function visitPivot(ExceptionMappingCompilerPivotNode $pivotCompilerNode): ExceptionMappingCompiler;
}
