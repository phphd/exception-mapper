<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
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

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        return $objectCompiler->deriveWith($this->decorated($this->deriver->visitObject(...)));
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        return $propertyCompiler->deriveWith($this->decorated($this->deriver->visitProperty(...)));
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        return $cascadePropertyCompiler->deriveWith($this->decorated($this->deriver->visitCascadeProperty(...)));
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        return $catchCompiler->deriveWith($this->decorated($this->deriver->visitCatch(...)));
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param Closure(ExceptionMappingCompilerNode<ExceptionMappingCompiler<TReflector,TPrint>>):ExceptionMappingCompiler<TReflector,TPrint> $visit
     *
     * @return DecoratedCompilerNodeDeriver<TReflector,TPrint>
     */
    private function decorated(Closure $visit): DecoratedCompilerNodeDeriver
    {
        return new DecoratedCompilerNodeDeriver($visit, $this->decoratorStack);
    }
}
