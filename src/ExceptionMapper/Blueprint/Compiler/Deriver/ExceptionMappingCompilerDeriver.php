<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionProperty;
use Throwable;

use function interface_exists;

// load the factory functions
interface_exists(ExceptionMappingCompilerHandle::class);

/** @api */
interface ExceptionMappingCompilerDeriver
{
    /**
     * @param ExceptionMappingCompilerHandle<covariant ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>> $objectHandle
     *
     * @return ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
     */
    public function object(ExceptionMappingCompilerHandle $objectHandle): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerHandle<covariant ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>> $propertyHandle
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
     */
    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerHandle<covariant ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>> $cascadePropertyHandle
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>
     */
    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerHandle<covariant ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>> $catchHandle
     *
     * @return ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>
     */
    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler;
}
