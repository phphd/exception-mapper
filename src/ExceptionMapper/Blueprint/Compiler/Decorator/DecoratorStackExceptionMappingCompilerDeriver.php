<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use SplStack;

/** @internal */
final class DecoratorStackExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver
{
    /** @var SplStack<ExceptionMappingCompilerDecoratorPrototype> */
    public readonly SplStack $decoratorStack;

    private function __construct(
        private readonly ExceptionMappingCompilerDeriver $deriver,
    ) {
        $this->decoratorStack = new SplStack();
    }

    public static function of(ExceptionMappingCompilerDeriver $deriver): self
    {
        return $deriver instanceof self ? $deriver : new self($deriver);
    }

    public function addToStack(ExceptionMappingCompilerDecoratorPrototype $decorator): void
    {
        $this->decoratorStack->push($decorator);
    }

    public function object(ExceptionMappingCompilerHandle $objectHandle): ExceptionMappingCompiler
    {
        return $objectHandle->deriveCompilerWith($this->decoratorStack($this->deriver->object(...)));
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler
    {
        return $propertyHandle->deriveCompilerWith($this->decoratorStack($this->deriver->property(...)));
    }

    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): ExceptionMappingCompiler
    {
        return $cascadePropertyHandle->deriveCompilerWith($this->decoratorStack($this->deriver->cascadeProperty(...)));
    }

    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler
    {
        return $catchHandle->deriveCompilerWith($this->decoratorStack($this->deriver->catch(...))); // @phpstan-ignore argument.type (https://github.com/phpstan/phpstan-src/pull/7518)
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param Closure(ExceptionMappingCompilerHandle<covariant ExceptionMappingCompiler<TReflector,TPrint>>):ExceptionMappingCompiler<TReflector,TPrint> $derive
     *
     * @return DecoratorStackCompilerHandleDeriver<TReflector,TPrint>
     */
    private function decoratorStack(Closure $derive): DecoratorStackCompilerHandleDeriver
    {
        return new DecoratorStackCompilerHandleDeriver($derive, $this->decoratorStack);
    }
}
