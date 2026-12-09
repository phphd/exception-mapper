<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use BadMethodCallException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingTargetCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use ReflectionAttribute;
use Throwable;
use Webmozart\Assert\Assert;

use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\reference;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerDeriver<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 * @implements ExceptionMappingCompilerNodeVisitor<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>,ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 */
final class CatchEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerNodeVisitor
{
    /** @deprecated  */
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->deriveWith($this);
        }

        Assert::isInstanceOf($compiler, CatchExceptionMappingCompiler::class);

        return new CatchEagerExceptionMappingCompiler($compiler);
    }

    public function deriveCompilerFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitReference(reference($compiler));
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        return $catchCompiler->accept($this);
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        throw new BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        throw new BadMethodCallException('Not implemented visitProperty() method');
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        throw new BadMethodCallException('Not implemented visitCascadeProperty() method');
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler
    {
        return $compilerReference->referencedCompiler->deriveWith($this);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler
    {
        return $compilerDecorator->decorator;
    }

    public function visitTarget(ExceptionMappingTargetCompilerNode $targetCompiler): ExceptionMappingCompiler
    {
        return new CatchEagerExceptionMappingCompiler($targetCompiler->compiler);
    }
}
