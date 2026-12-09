<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerPivotNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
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
 * @implements ExceptionMappingCompilerDeriver<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 * @implements ExceptionMappingCompilerNodeVisitor<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>,ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 */
final class PropertyEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerNodeVisitor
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

    /** @deprecated  */
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->deriveWith($this);
        }

        Assert::isInstanceOf($compiler, PropertyExceptionMappingCompiler::class);

        return new PropertyEagerExceptionMappingCompiler(new PropertyExceptionMappingCompiler($this->catchEagerCompiler));
    }

    public function deriveFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitProperty(new ExceptionMappingCompilerReferenceNode($compiler));
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        return $propertyCompiler->accept($this);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($catchCompiler, ExceptionMappingCompilerReferenceNode::class);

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

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler
    {
        return $compilerReference->referencedCompiler->deriveWith($this);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler
    {
        return $compilerDecorator->compilerDecorator;
    }

    public function visitPivot(ExceptionMappingCompilerPivotNode $pivotCompiler): ExceptionMappingCompiler
    {
        return new PropertyEagerExceptionMappingCompiler($pivotCompiler->compiler);
    }
}
