<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerNode;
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

/**
 * Wraps every compiler of a graph that {@see ExceptionMappingCompiler::derivativeOf()} rebuilds.
 *
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerDerivator
{
    /**
     * @param ExceptionMappingCompiler $compiler
     *
     * @return ExceptionMappingCompiler
     */
    public function deriveFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>> $objectCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
     */
    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler;

    // Innermost-first order (post-order): Last-in -> first-out:
    // 1. ObjectExceptionMappingCompiler: visitObject()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitObject()
    // 3. FaultTolerantExceptionMappingCompiler: visitObject()

    // Outermost-fist order (pre-order): First-in -> last-out: // OK, with a $innerObjectCompiler check
    // 1. FaultTolerantExceptionMappingCompiler: visitObject()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitObject()
    // 3. ObjectExceptionMappingCompiler: visitObject()

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>> $propertyCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
     */
    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler;

    // Innermost-first order (post-order): Last-in -> first-out:
    // 1. PropertyExceptionMappingCompiler: visitProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitProperty()
    // 3. FaultTolerantExceptionMappingCompiler: visitProperty()

    // Outermost-fist order (pre-order): First-in -> last-out:
    // 1. FaultTolerantExceptionMappingCompiler: visitProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitProperty()
    // 3. PropertyExceptionMappingCompiler: visitProperty()

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>> $cascadePropertyCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>
     */
    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler;

    // Innermost-first order (post-order): Last-in -> first-out: // travels through all decorators
    // 1. CascadePropertyExceptionMappingCompiler: visitCascadeProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCascadeProperty()
    // 3. FaultTolerantExceptionMappingCompiler: visitCascadeProperty()

    // Outermost-fist order (pre-order): First-in -> last-out:
    // 1. FaultTolerantExceptionMappingCompiler: visitCascadeProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCascadeProperty()
    // 3. CascadePropertyExceptionMappingCompiler: visitCascadeProperty()

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>> $catchCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>
     */
    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler;

    // Innermost-first order (post-order): Last-in -> first-out:  // travels through all decorators
    // 1. CatchExceptionMappingCompiler: visitCatch()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCatch()
    // 3. FaultTolerantExceptionMappingCompiler: visitCatch()

    // Outermost-fist order (pre-order): First-in -> last-out:
    // 1. FaultTolerantExceptionMappingCompiler: visitCatch()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCatch()
    // 3. CatchExceptionMappingCompiler: visitCatch()
}
