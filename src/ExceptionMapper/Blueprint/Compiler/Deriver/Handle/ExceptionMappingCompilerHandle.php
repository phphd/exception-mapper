<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecoratorPrototype;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use SplStack;

/**
 * @api
 *
 * @template TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerHandle
{
    /**
     * @template TOutCompiler of ExceptionMappingCompiler
     *
     * @param ExceptionMappingCompilerHandleDeriver<contravariant TCompiler|TOutCompiler,TOutCompiler> $deriver
     *
     * @return TOutCompiler
     */
    public function deriveCompilerWith(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompiler;
}

/**
 * @internal
 *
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
 * @internal
 *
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
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler<*,*>
 *
 * @param TCompiler $compiler
 *
 * @return ExceptionMappingTargetCompilerHandle<TCompiler>
 */
function target(ExceptionMappingCompiler $compiler): ExceptionMappingTargetCompilerHandle
{
    return new ExceptionMappingTargetCompilerHandle($compiler);
}
