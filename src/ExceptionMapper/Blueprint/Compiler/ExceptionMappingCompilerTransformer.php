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
    /** @return ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>> */
    public function visitObject(ExceptionMappingCompiler $objectCompiler, ?ExceptionMappingCompiler $innerObjectCompiler = null): ExceptionMappingCompiler;

    /** @return ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
    public function visitProperty(ExceptionMappingCompiler $propertyCompiler, ?ExceptionMappingCompiler $innerPropertyCompiler = null): ExceptionMappingCompiler;

    /** @return ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint> */
    public function visitCascadeProperty(ExceptionMappingCompiler $cascadePropertyCompiler, ?ExceptionMappingCompiler $innerCascadePropertyCompiler = null): ExceptionMappingCompiler;

    /** @return ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>> */
    public function visitCatch(ExceptionMappingCompiler $catchCompiler, ?ExceptionMappingCompiler $innerCatchCompiler = null): ExceptionMappingCompiler;
}
