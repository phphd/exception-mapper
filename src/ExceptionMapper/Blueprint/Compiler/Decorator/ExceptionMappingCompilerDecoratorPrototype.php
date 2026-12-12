<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/** @internal */
interface ExceptionMappingCompilerDecoratorPrototype
{
    /**
     * @template TCompiler of ExceptionMappingCompiler
     *
     * @param TCompiler $compiler
     *
     * @return TCompiler
     */
    public function decorate(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler;
}
