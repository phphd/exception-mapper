<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use ReflectionClass;
use ReflectionException;

/**
 * @internal
 *
 * @template T of object
 *
 * @implements ObjectExceptionMatcherBlueprintRegistry<T>
 */
final class CompilingObjectExceptionMatcherBlueprintRegistry implements ObjectExceptionMatcherBlueprintRegistry
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionClass<T>,ObjectExceptionMatcherBlueprint<T>> */
        private readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    /**
     * @param class-string<T> $className
     *
     * @throws ReflectionException
     *
     * @return ?ObjectExceptionMatcherBlueprint<T>
     */
    public function getMatcherBlueprint(string $className): ?ObjectExceptionMatcherBlueprint
    {
        return $this->compiler->compile(new ReflectionClass($className));
    }
}
