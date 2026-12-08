<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\PropertyExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use ReflectionProperty;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerTransformer<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 */
final class PropertyEagerExceptionMappingCompilerDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>> */
        public readonly ExceptionMappingCompiler $catchEagerCompiler,
    ) {
    }
    // Middleware:
    // 1. wrap PropertyExceptionMappingCompiler with a PropertyEagerExceptionMappingCompiler
    // 2. replace a $catchCompiler with a EagerExceptionMappingCompiler::class.'<'.ReflectionAttribute::class.'<'.Catch_::class.'>,'.CatchExceptionMatcherBlueprint::class.'>'

    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->transformed($this);
        }

        Assert::isInstanceOf($compiler, PropertyExceptionMappingCompiler::class);

        return new PropertyEagerExceptionMappingCompiler(new PropertyExceptionMappingCompiler($this->catchEagerCompiler));
    }

    // Innermost-first order (post-order): Last-in -> first-out:
    // 1. PropertyExceptionMappingCompiler: visitProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitProperty()
    // 3. FaultTolerantExceptionMappingCompiler: visitProperty()

    // Outermost-fist order (pre-order): First-in -> last-out: // better
    // 1. FaultTolerantExceptionMappingCompiler: visitProperty()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitProperty()
    // 3. PropertyExceptionMappingCompiler: visitProperty()
    public function visitProperty(ExceptionMappingCompiler $propertyCompiler, ?ExceptionMappingCompiler $innerPropertyCompiler = null): ExceptionMappingCompiler
    {
        if (null !== $innerPropertyCompiler) {
            return $propertyCompiler;
        }

        return new PropertyEagerExceptionMappingCompiler($propertyCompiler);
    }

    // Innermost-first order (post-order): Last-in -> first-out:  // travels through all decorators
    // 1. CatchExceptionMappingCompiler: visitCatch()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCatch()
    // 3. FaultTolerantExceptionMappingCompiler: visitCatch()

    // Outermost-fist order (pre-order): First-in -> last-out: // better
    // 1. FaultTolerantExceptionMappingCompiler: visitCatch()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCatch()
    // 3. CatchExceptionMappingCompiler: visitCatch()
    public function visitCatch(ExceptionMappingCompiler $catchCompiler, ?ExceptionMappingCompiler $innerCatchCompiler = null): ExceptionMappingCompiler
    {
        return $this->catchEagerCompiler;
    }

    public function visitObject(ExceptionMappingCompiler $objectCompiler, ?ExceptionMappingCompiler $innerObjectCompiler = null): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitCascadeProperty(ExceptionMappingCompiler $cascadePropertyCompiler, ?ExceptionMappingCompiler $innerCascadePropertyCompiler = null
    ): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCascadeProperty() method');
    }
}
