<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use BadMethodCallException;
use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use ReflectionClass;
use ReflectionProperty;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerTransformer<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>>
 */
final class ObjectEagerExceptionMappingCompilerDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $propertyEagerCompiler,
    ) {
    }

    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->transformed($this);
        }

        Assert::isInstanceOf($compiler, ObjectExceptionMappingCompiler::class);

        return new ObjectEagerExceptionMappingCompiler(new ObjectExceptionMappingCompiler(
            $this->propertyEagerCompiler,
            $compiler->cascadePropertyCompiler,
        ));
    }

    // Innermost-first order (post-order): Last-in -> first-out:
    // 1. ObjectExceptionMappingCompiler: visitObject()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitObject()
    // 3. FaultTolerantExceptionMappingCompiler: visitObject()

    // Outermost-fist order (pre-order): First-in -> last-out: // OK, with a $innerObjectCompiler check
    // 1. FaultTolerantExceptionMappingCompiler: visitObject()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitObject()
    // 3. ObjectExceptionMappingCompiler: visitObject()
    public function visitObject(ExceptionMappingCompiler $objectCompiler, ?ExceptionMappingCompiler $innerObjectCompiler = null): ExceptionMappingCompiler
    {
        if (null !== $innerObjectCompiler) {
            return $objectCompiler;
        }

        return new ObjectEagerExceptionMappingCompiler($objectCompiler);
    }

    // Innermost-first order (post-order): Last-in -> first-out: // travels through all decorators
    // 1. PropertyExceptionMappingCompiler: visitProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitProperty()
    // 3. FaultTolerantExceptionMappingCompiler: visitProperty()

    // Outermost-fist order (pre-order): First-in -> last-out: // better
    // 1. FaultTolerantExceptionMappingCompiler: visitProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitProperty()
    // 3. PropertyExceptionMappingCompiler: visitProperty()
    public function visitProperty(ExceptionMappingCompiler $propertyCompiler, ?ExceptionMappingCompiler $innerPropertyCompiler = null): ExceptionMappingCompiler
    {
        return $this->propertyEagerCompiler;
    }

    // Innermost-first order (post-order): Last-in -> first-out: // travels through all decorators
    // 1. CascadePropertyExceptionMappingCompiler: visitCascadeProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCascadeProperty()
    // 3. FaultTolerantExceptionMappingCompiler: visitCascadeProperty()

    // Outermost-fist order (pre-order): First-in -> last-out: // better
    // 1. FaultTolerantExceptionMappingCompiler: visitCascadeProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCascadeProperty()
    // 3. CascadePropertyExceptionMappingCompiler: visitCascadeProperty()
    public function visitCascadeProperty(ExceptionMappingCompiler $cascadePropertyCompiler, ?ExceptionMappingCompiler $innerCascadePropertyCompiler = null): ExceptionMappingCompiler
    {
        return $cascadePropertyCompiler;
    }

    public function visitCatch(ExceptionMappingCompiler $catchCompiler, ?ExceptionMappingCompiler $innerCatchCompiler = null): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCatch() method');
    }
}
