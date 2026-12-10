<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecoratorPrototype;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use SplStack;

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
     * @param ExceptionMappingCompilerNodeDeriver<TCompiler,TResultCompiler> $visitor
     *
     * @return TResultCompiler
     */
    public function deriveWith(ExceptionMappingCompilerNodeDeriver $visitor): ExceptionMappingCompiler;
}

/**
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
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @param SplStack<ExceptionMappingCompilerDecoratorPrototype> $decoratorStack
 * @param TCompiler $innerCompiler
 *
 * @return ExceptionMappingCompilerDecoratorNode<TCompiler>
 */
function decorator(SplStack $decoratorStack, ExceptionMappingCompiler $innerCompiler): ExceptionMappingCompilerDecoratorNode
{
    return new ExceptionMappingCompilerDecoratorNode($decoratorStack, $innerCompiler);
}

/**
 * @param TCompiler $compiler
 *
 * @return ExceptionMappingTargetCompilerNode<TCompiler>
 *
 * @template TCompiler of ExceptionMappingCompiler
 */
function target(ExceptionMappingCompiler $compiler): ExceptionMappingTargetCompilerNode
{
    return new ExceptionMappingTargetCompilerNode($compiler);
}
