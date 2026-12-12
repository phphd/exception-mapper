<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecoratorPrototype;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use SplStack;

/**
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerHandle
{
    /**
     * @template TResultCompiler of ExceptionMappingCompiler
     *
     * @param ExceptionMappingCompilerHandleDeriver<TCompiler,TResultCompiler> $deriver
     *
     * @return TResultCompiler
     */
    public function deriveCompilerWith(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompiler;
}

/**
 * @template TCompiler of ExceptionMappingCompiler<*,*>
 *
 * @param TCompiler $referencedCompiler
 *
 * @return ExceptionMappingCompilerReferenceHandle<TCompiler>
 */
function reference(ExceptionMappingCompiler $referencedCompiler): ExceptionMappingCompilerReferenceHandle
{
    return new ExceptionMappingCompilerReferenceHandle($referencedCompiler);
}

/**
 * @template TCompiler of ExceptionMappingCompiler<*,*>
 *
 * @param SplStack<ExceptionMappingCompilerDecoratorPrototype> $decoratorStack
 * @param TCompiler $innerCompiler
 *
 * @return ExceptionMappingCompilerDecoratorHandle<TCompiler>
 */
function decorator(SplStack $decoratorStack, ExceptionMappingCompiler $innerCompiler): ExceptionMappingCompilerDecoratorHandle
{
    return new ExceptionMappingCompilerDecoratorHandle(clone $decoratorStack, $innerCompiler);
}

/**
 * @param TCompiler $compiler
 *
 * @return ExceptionMappingTargetCompilerHandle<TCompiler>
 *
 * @template TCompiler of ExceptionMappingCompiler<*,*>
 */
function target(ExceptionMappingCompiler $compiler): ExceptionMappingTargetCompilerHandle
{
    return new ExceptionMappingTargetCompilerHandle($compiler);
}
