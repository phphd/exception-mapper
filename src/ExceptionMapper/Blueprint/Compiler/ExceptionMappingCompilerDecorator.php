<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

use function get_object_vars;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler<TReflector,TPrint>
 *
 * @implements ExceptionMappingCompiler<TReflector,TPrint>
 */
abstract class ExceptionMappingCompilerDecorator implements ExceptionMappingCompiler
{
    /** @var TCompiler */
    public readonly ExceptionMappingCompiler $compiler;

    final public function derivativeOf(ExceptionMappingCompilerDerivator $derivator): static
    {
        // [
        //    FaultTolerance *
        //    ExceptionWrapping *
        //    Object: visitObject($this)
        // ]

        if (!$derivator instanceof ExceptionMappingCompilerDecoratorDerivator) {
            $derivator = new ExceptionMappingCompilerDecoratorDerivator($derivator);
        }

        return $derivator->visitDecorator(new ExceptionMappingCompilerDecoratorNode($this->cloneWith([
            'compiler' => $innerCompiler = $this->compiler->derivativeOf($derivator),
        ]), $innerCompiler));
    }

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    abstract public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint;

    final public function __call(string $name, array $arguments): mixed
    {
        return $this->compiler->{$name}(...$arguments);
    }

    /** @param array<string,mixed> $properties */
    private function cloneWith(array $properties): static
    {
        if (\PHP_VERSION_ID < 80500) {
            return new static(...$properties + $this->getObjectProperties());
        }

        return 'clone'($this, $properties); // Quoted 'clone' to preserve 8.1-8.4 parser compatibility
    }

    /** @return array<string,mixed> */
    private function getObjectProperties(): array
    {
        /** @var array<string,mixed> */
        return (fn(): array => get_object_vars($this))->bindTo($this, static::class)->call($this);
    }
}
