<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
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
 * @implements ExceptionMappingCompilerDerivator<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 */
final class PropertyEagerExceptionMappingCompilerDerivator implements ExceptionMappingCompilerDerivator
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
            return $compiler->derivativeOf($this);
        }

        Assert::isInstanceOf($compiler, PropertyExceptionMappingCompiler::class);

        return new PropertyEagerExceptionMappingCompiler(new PropertyExceptionMappingCompiler($this->catchEagerCompiler));
    }

    public function derive(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitProperty(ExceptionMappingCompilerNode::reference($compiler));
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        return $propertyCompiler->accept(
            referenceVisitor: fn (): ExceptionMappingCompiler => $propertyCompiler->cascade($this),
            decoratorVisitor: $propertyCompiler->getCompiler(...),
            pivotVisitor: static fn (): ExceptionMappingCompiler => new PropertyEagerExceptionMappingCompiler($propertyCompiler->getCompiler()),
        );
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        Assert::true($catchCompiler->isReference());

        return $this->catchEagerCompiler;
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCascadeProperty() method');
    }
}
