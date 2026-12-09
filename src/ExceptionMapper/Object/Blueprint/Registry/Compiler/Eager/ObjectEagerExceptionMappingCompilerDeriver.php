<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use BadMethodCallException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingTargetCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeVisitor;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use ReflectionClass;
use ReflectionProperty;
use Webmozart\Assert\Assert;

use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\reference;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerDeriver<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>>
 * @implements ExceptionMappingCompilerNodeVisitor<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>,ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>>
 */
final class ObjectEagerExceptionMappingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerNodeVisitor
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $propertyEagerCompiler,
    ) {
    }

    /** @deprecated  */
    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->deriveWith($this);
        }

        Assert::isInstanceOf($compiler, ObjectExceptionMappingCompiler::class);

        return new ObjectEagerExceptionMappingCompiler(new ObjectExceptionMappingCompiler(
            $this->propertyEagerCompiler,
            $compiler->cascadePropertyCompiler,
        ));
    }

    public function deriveCompilerFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        return $this->visitReference(reference($compiler));
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        return $objectCompiler->accept($this);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($propertyCompiler, ExceptionMappingCompilerReferenceNode::class);

        return $this->propertyEagerCompiler;
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($cascadePropertyCompiler, ExceptionMappingCompilerReferenceNode::class);

        return $cascadePropertyCompiler->referencedCompiler;
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        throw new BadMethodCallException('Not implemented visitCatch() method');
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
        return new ObjectEagerExceptionMappingCompiler($targetCompiler->compiler);
    }
}
