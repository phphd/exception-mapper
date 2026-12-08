<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use Closure;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionProperty;
use Throwable;

/**
 * Wraps every compiler of a graph that {@see ExceptionMappingCompiler::transformed()} rebuilds.
 *
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerTransformer
{
    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>> $objectNode
     *
     * @return ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
     */
    public function visitObject(ExceptionMappingCompilerNode $objectNode): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>> $propertyNode
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
     */
    public function visitProperty(ExceptionMappingCompilerNode $propertyNode): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>> $cascadePropertyNode
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>
     */
    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyNode): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>> $catchNode
     *
     * @return ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>
     */
    public function visitCatch(ExceptionMappingCompilerNode $catchNode): ExceptionMappingCompiler;
}
