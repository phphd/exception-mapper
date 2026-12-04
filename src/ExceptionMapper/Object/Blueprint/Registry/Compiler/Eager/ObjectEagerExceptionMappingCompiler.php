<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecoratorInjector;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use ReflectionClass;
use Reflector;
use Throwable;

use function is_array;
use function iterator_to_array;

/**
 * @internal
 *
 * @implements EagerExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
 */
final class ObjectEagerExceptionMappingCompiler implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>> */
        private readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function injecting(ExceptionMappingCompilerDecoratorInjector $middleware): self
    {
        return new self($middleware->injectTo($this->compiler));
    }

    /** @param ReflectionClass<object> $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?ObjectExceptionMatcherBlueprint
    {
        if (null === $objectPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->precompile($objectPrint);
    }

    /**
     * @param ObjectExceptionMatcherBlueprint<object> $print
     *
     * @return ObjectExceptionMatcherBlueprint<object>
     */
    public function precompile(ExceptionMatcherBlueprint $print): ObjectExceptionMatcherBlueprint
    {
        if (!is_array($print->catchPropertyPrints)) {
            $catchPropertyPrints = iterator_to_array($print->catchPropertyPrints, preserve_keys: false);
        }

        if (!is_array($print->cascadePropertyPrints)) {
            $cascadePropertyPrints = iterator_to_array($print->cascadePropertyPrints, preserve_keys: false);
        }

        if (!isset($catchPropertyPrints) && !isset($cascadePropertyPrints)) {
            return $print;
        }

        return new ObjectExceptionMatcherBlueprint(
            $print->className,
            $catchPropertyPrints ?? $print->catchPropertyPrints,
            $cascadePropertyPrints ?? $print->cascadePropertyPrints,
        );
    }

    public function __call(string $name, array $arguments): ExceptionMappingPrintCompilationFailedException
    {
        return $this->compiler->$name(...$arguments);
    }
}
