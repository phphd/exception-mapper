<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator;

use BadFunctionCallException;
use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use SplStack;

use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\decorator;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @implements ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<TReflector,TPrint>>
 */
final class DecoratorStackCompilerHandleDeriver implements ExceptionMappingCompilerHandleDeriver
{
    public function __construct(
        /** @var Closure(ExceptionMappingCompilerHandle<covariant ExceptionMappingCompiler<TReflector,TPrint>>):ExceptionMappingCompiler<TReflector,TPrint> */
        private readonly Closure $deriver,
        /** @var SplStack<ExceptionMappingCompilerDecoratorPrototype> */
        private readonly SplStack $decoratorStack,
    ) {
    }

    public function reference(ExceptionMappingCompilerReferenceHandle $reference): ExceptionMappingCompiler
    {
        // Child compiler: uses its own decoration chain under the hood
        return ($this->deriver)($reference);
    }

    public function target(ExceptionMappingTargetCompilerHandle $target): ExceptionMappingCompiler
    {
        $compiler = ($this->deriver)($target);

        while (!$this->decoratorStack->isEmpty()) {
            $compiler = ($this->deriver)(decorator($this->decoratorStack, $compiler));

            $this->decoratorStack->pop();
        }

        return $compiler;
    }

    /** @codeCoverageIgnore - never called: guards against unexpected handle */
    public function decorator(ExceptionMappingCompilerDecoratorHandle $decorator): ExceptionMappingCompiler
    {
        throw new BadFunctionCallException('A target compiler should never present itself under decorator() handle.');
    }
}
