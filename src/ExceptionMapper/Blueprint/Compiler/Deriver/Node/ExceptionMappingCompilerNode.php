<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerNode
{
    /**
     * @template TResultCompiler of ExceptionMappingCompiler
     *
     * @param ExceptionMappingCompilerNodeVisitor<TCompiler,TResultCompiler> $visitor
     *
     * @return TResultCompiler
     */
    public function accept(ExceptionMappingCompilerNodeVisitor $visitor): ExceptionMappingCompiler;
}

/**
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @param TCompiler $referencedCompiler
 *
 * @return ExceptionMappingCompilerReferenceNode<TCompiler>
 */
function reference(ExceptionMappingCompiler $referencedCompiler): ExceptionMappingCompilerReferenceNode
{
    return new ExceptionMappingCompilerReferenceNode($referencedCompiler);
}

/**
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @param TCompiler $compilerDecorator
 * @param TCompiler $innerCompiler
 *
 * @return ExceptionMappingCompilerDecoratorNode<TCompiler>
 */
function decorator(ExceptionMappingCompiler $compilerDecorator, ExceptionMappingCompiler $innerCompiler): ExceptionMappingCompilerDecoratorNode
{
    return new ExceptionMappingCompilerDecoratorNode($compilerDecorator, $innerCompiler);
}

/**
 * @param TCompiler $compiler
 *
 * @return ExceptionMappingTargetCompilerNode<TCompiler>
 *@internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 */
function target(ExceptionMappingCompiler $compiler): ExceptionMappingTargetCompilerNode
{
    return new ExceptionMappingTargetCompilerNode($compiler);
}
