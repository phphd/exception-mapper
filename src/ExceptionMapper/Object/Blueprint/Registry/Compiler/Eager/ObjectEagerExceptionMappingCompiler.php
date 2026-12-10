<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use ReflectionClass;
use Reflector;

use function is_array;
use function iterator_to_array;

/**
 * @internal
 *
 * @extends ExceptionMappingCompilerDecorator<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>,ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>>
 * @implements EagerExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
 */
final class ObjectEagerExceptionMappingCompiler extends ExceptionMappingCompilerDecorator implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>> */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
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
}
