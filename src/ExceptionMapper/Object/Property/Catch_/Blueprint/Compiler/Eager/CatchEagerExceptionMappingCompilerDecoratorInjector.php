<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use ReflectionAttribute;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerTransformer<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 */
final class CatchEagerExceptionMappingCompilerDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->transformed($this);
        }

        Assert::isInstanceOf($compiler, CatchExceptionMappingCompiler::class);

        return new CatchEagerExceptionMappingCompiler($compiler);
    }

    // Innermost-first order (post-order): Last-in -> first-out:
    // 1. CatchExceptionMappingCompiler: visitCatch()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCatch()
    // 3. FaultTolerantExceptionMappingCompiler: visitCatch()

    // Outermost-fist order (pre-order): First-in -> last-out:
    // 1. FaultTolerantExceptionMappingCompiler: visitCatch()
    // 2. ExceptionWrappingExceptionMappingCompiler: visitCatch()
    // 3. CatchExceptionMappingCompiler: visitCatch()
    public function visitCatch(ExceptionMappingCompiler $catchCompiler, ?ExceptionMappingCompiler $innerCatchCompiler = null): ExceptionMappingCompiler
    {
        if (null !== $innerCatchCompiler) {
            return $catchCompiler;
        }

        return new CatchEagerExceptionMappingCompiler($catchCompiler);
    }

    public function visitObject(
        ExceptionMappingCompiler $objectCompiler,
        ?ExceptionMappingCompiler $innerObjectCompiler = null
    ): ExceptionMappingCompiler {
        throw new \BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitProperty(
        ExceptionMappingCompiler $propertyCompiler,
        ?ExceptionMappingCompiler $innerPropertyCompiler = null
    ): ExceptionMappingCompiler {
        throw new \BadMethodCallException('Not implemented visitProperty() method');
    }

    public function visitCascadeProperty(
        ExceptionMappingCompiler $cascadePropertyCompiler,
        ?ExceptionMappingCompiler $innerCascadePropertyCompiler = null
    ): ExceptionMappingCompiler {
        throw new \BadMethodCallException('Not implemented visitCascadeProperty() method');
    }
}
