<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator;

use BadFunctionCallException;
use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingTargetCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;
use SplStack;

use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\decorator;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @implements ExceptionMappingCompilerNodeDeriver<ExceptionMappingCompiler<TReflector,TPrint>,ExceptionMappingCompiler<TReflector,TPrint>>
 */
final class DecoratedCompilerNodeDeriver implements ExceptionMappingCompilerNodeDeriver
{
    public function __construct(
        /** @var Closure(ExceptionMappingCompilerNode<ExceptionMappingCompiler<TReflector,TPrint>>):ExceptionMappingCompiler<TReflector,TPrint> */
        private readonly Closure $visit,
        /** @var SplStack<ExceptionMappingCompilerDecoratorPrototype> */
        private readonly SplStack $decoratorStack,
    ) {
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler
    {
        // Child compiler: uses its own decoration chain under the hood
        return ($this->visit)($compilerReference);
    }

    public function visitTarget(ExceptionMappingTargetCompilerNode $targetCompiler): ExceptionMappingCompiler
    {
        $compiler = ($this->visit)($targetCompiler);

        while (!$this->decoratorStack->isEmpty()) {
            $compiler = ($this->visit)(decorator($this->decoratorStack, $compiler));

            $this->decoratorStack->pop();
        }

        return $compiler;
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler
    {
        throw new BadFunctionCallException('A target compiler should never visits itself as a decorator() node.');
    }
}
