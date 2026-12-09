<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use ReflectionAttribute;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerDerivator<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>>
 */
final class CatchEagerExceptionMappingCompilerDerivator implements ExceptionMappingCompilerDerivator
{
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->derivativeOf($this);
        }

        Assert::isInstanceOf($compiler, CatchExceptionMappingCompiler::class);

        return new CatchEagerExceptionMappingCompiler($compiler);
    }

    public function derive(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitCatch(ExceptionMappingCompilerNode::reference($compiler));
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        return $catchCompiler->accept(
            fn (ExceptionMappingCompilerNode $reference): ExceptionMappingCompiler => $reference->getCompiler()->derivativeOf($this),
            static fn (ExceptionMappingCompilerNode $decorator): ExceptionMappingCompiler => $decorator->getCompiler(),
            static fn (ExceptionMappingCompilerNode $core): ExceptionMappingCompiler => new CatchEagerExceptionMappingCompiler($core->getCompiler()),
        );
//        if (!$catchCompiler->isCore()) {
//            return $catchCompiler->getCompiler();
//        }
//
//        return new CatchEagerExceptionMappingCompiler($catchCompiler->getCompiler());
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitProperty() method');
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCascadeProperty() method');
    }
}
