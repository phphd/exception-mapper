<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerSubtreeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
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
 * @implements ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>,ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 */
final class PropertyEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerHandleDeriver
{
    use ExceptionMappingCompilerSubtreeDeriver;

    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>> */
        public readonly ExceptionMappingCompiler $catchEagerCompiler,
    ) {
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler
    {
        return $propertyHandle->deriveCompilerWith($this);
    }

    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($catchHandle, ExceptionMappingCompilerReferenceHandle::class);

        return $this->catchEagerCompiler;
    }

    public function reference(ExceptionMappingCompilerReferenceHandle $reference): ExceptionMappingCompiler
    {
        return $reference->referencedCompiler->deriveWith($this);
    }

    public function decorator(ExceptionMappingCompilerDecoratorHandle $decorator): ExceptionMappingCompiler
    {
        return $decorator->decorate();
    }

    public function target(ExceptionMappingTargetCompilerHandle $target): ExceptionMappingCompiler
    {
        return new PropertyEagerExceptionMappingCompiler($target->compiler);
    }
}
