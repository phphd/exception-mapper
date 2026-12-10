<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerSubtreeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>,ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 */
final class CatchEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerHandleDeriver
{
    use ExceptionMappingCompilerSubtreeDeriver;

    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler
    {
        return $catchHandle->deriveCompilerWith($this);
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
        return new CatchEagerExceptionMappingCompiler($target->compiler);
    }
}
