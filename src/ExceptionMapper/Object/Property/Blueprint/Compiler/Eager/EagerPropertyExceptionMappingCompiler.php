<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Decorator\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use ReflectionProperty;
use Reflector;

/**
 * @internal
 *
 * @extends ExceptionMappingCompilerDecorator<ReflectionProperty,PropertyExceptionMatcherBlueprint,ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 * @implements EagerExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
 */
final class EagerPropertyExceptionMappingCompiler extends ExceptionMappingCompilerDecorator implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /** @param ReflectionProperty $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?PropertyExceptionMatcherBlueprint
    {
        if (null === $propertyPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->compiler->materialize($propertyPrint);
    }
}
