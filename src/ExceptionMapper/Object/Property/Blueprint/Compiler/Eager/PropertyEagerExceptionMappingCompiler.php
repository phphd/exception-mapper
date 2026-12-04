<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use ReflectionProperty;
use Reflector;
use Throwable;

use function is_array;
use function iterator_to_array;

/**
 * @internal
 *
 * @implements EagerExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
 */
final class PropertyEagerExceptionMappingCompiler implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        private readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function injecting(ExceptionMappingCompilerDecoratorInjector $middleware): self
    {
        return new self($middleware->injectTo($this->compiler));
    }

    /** @param ReflectionProperty $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?PropertyExceptionMatcherBlueprint
    {
        if (null === $propertyPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->precompile($propertyPrint);
    }

    /** @param PropertyExceptionMatcherBlueprint $print */
    public function precompile(ExceptionMatcherBlueprint $print): PropertyExceptionMatcherBlueprint
    {
        if (is_array($print->catchPrints)) {
            return $print;
        }

        return new PropertyExceptionMatcherBlueprint(
            $print->property,
            iterator_to_array($print->catchPrints, preserve_keys: false),
        );
    }

    public function __call(string $name, array $arguments): ExceptionMappingPrintCompilationFailedException
    {
        return $this->compiler->$name(...$arguments);
    }
}
