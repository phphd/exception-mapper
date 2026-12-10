<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingTargetCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use Psr\Log\LoggerInterface;
use ReflectionClass;
use ReflectionProperty;
use Reflector;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerNodeDeriver<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>|ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>,ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>|ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 */
final class CompilationDefectCollectingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerNodeDeriver
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
    ) {
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        return $objectCompiler->deriveWith($this);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        return $propertyCompiler->deriveWith($this);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($cascadePropertyCompiler, ExceptionMappingCompilerReferenceNode::class);

        return $this->faultTolerant($cascadePropertyCompiler->referencedCompiler); // not deriving the referenced compiler
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($catchCompiler, ExceptionMappingCompilerReferenceNode::class);

        return $this->faultTolerant($catchCompiler->referencedCompiler); // not deriving the referenced compiler
    }

    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler
    {
        // Deriving the referenced compiler:
        // Adding fault-tolerance to the inner (property and catch) compilers.
        $derivedNode = $compilerReference->referencedCompiler->deriveWith($this);

        return $this->faultTolerant($derivedNode);
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler
    {
        return $compilerDecorator->decorate();
    }

    public function visitTarget(ExceptionMappingTargetCompilerNode $targetCompiler): ExceptionMappingCompiler
    {
        return $targetCompiler->compiler;
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return FaultTolerantExceptionMappingCompiler<TReflector,TPrint,ExceptionMappingCompiler<TReflector,TPrint>>
     */
    private function faultTolerant(ExceptionMappingCompiler $compiler): FaultTolerantExceptionMappingCompiler
    {
        Assert::notInstanceOf(
            $compiler,
            FaultTolerantExceptionMappingCompiler::class,
            'Linter\'s compiler is not expected to have fault-tolerance wrapper: debug mode never adds fault tolerance.',
        );

        return new FaultTolerantExceptionMappingCompiler($compiler, $this->errorReporter);
    }
}
