<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerSubtreeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingTargetCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerNodeDeriver<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>,ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 */
final class CatchEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerNodeDeriver
{
    use ExceptionMappingCompilerSubtreeDeriver;

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        return $catchCompiler->deriveWith($this);
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler
    {
        return $compilerReference->referencedCompiler->deriveWith($this);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler
    {
        return $compilerDecorator->decorate();
    }

    public function visitTarget(ExceptionMappingTargetCompilerNode $targetCompiler): ExceptionMappingCompiler
    {
        return new CatchEagerExceptionMappingCompiler($targetCompiler->compiler);
    }
}
