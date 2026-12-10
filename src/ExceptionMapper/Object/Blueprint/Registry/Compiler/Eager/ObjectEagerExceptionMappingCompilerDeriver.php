<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerSubtreeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use ReflectionClass;
use ReflectionProperty;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>,ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>>
 */
final class ObjectEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerHandleDeriver
{
    use ExceptionMappingCompilerSubtreeDeriver;

    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $propertyEagerCompiler,
    ) {
    }

    public function object(ExceptionMappingCompilerHandle $objectHandle): ExceptionMappingCompiler
    {
        return $objectHandle->deriveCompilerWith($this);
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($propertyHandle, ExceptionMappingCompilerReferenceHandle::class);

        return $this->propertyEagerCompiler;
    }

    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($cascadePropertyHandle, ExceptionMappingCompilerReferenceHandle::class);

        return $cascadePropertyHandle->referencedCompiler;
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
        return new ObjectEagerExceptionMappingCompiler($target->compiler);
    }
}
