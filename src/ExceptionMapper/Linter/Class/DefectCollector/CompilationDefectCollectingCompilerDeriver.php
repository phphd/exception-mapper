<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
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
 * @implements ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>|ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>,ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>|ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>>
 */
final class CompilationDefectCollectingCompilerDeriver implements ExceptionMappingCompilerDeriver, ExceptionMappingCompilerHandleDeriver
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
    ) {
    }

    public function object(ExceptionMappingCompilerHandle $objectHandle): ExceptionMappingCompiler
    {
        return $objectHandle->deriveCompilerWith($this);
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler
    {
        return $propertyHandle->deriveCompilerWith($this);
    }

    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($cascadePropertyHandle, ExceptionMappingCompilerReferenceHandle::class);

        return $this->defectCollecting($cascadePropertyHandle->referencedCompiler); // not deriving the referenced compiler
    }

    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($catchHandle, ExceptionMappingCompilerReferenceHandle::class);

        return $this->defectCollecting($catchHandle->referencedCompiler); // not deriving the referenced compiler
    }

    public function reference(ExceptionMappingCompilerReferenceHandle $reference): ExceptionMappingCompiler
    {
        // Deriving inner (property and catch) defect collecting compilers.
        return $reference->referencedCompiler->deriveWith($this);
    }

    public function decorator(ExceptionMappingCompilerDecoratorHandle $decorator): ExceptionMappingCompiler
    {
        $defectCollectingCompiler = $decorator->innerCompiler;

        if (!$defectCollectingCompiler instanceof FaultTolerantExceptionMappingCompiler) {
            return $decorator->decorate();
        }

        return $this->defectCollecting( // float the defect collecting decorator up
            $decorator->stack
                ->top()
                ->decorate($defectCollectingCompiler->compiler)
        );
    }

    public function target(ExceptionMappingTargetCompilerHandle $target): ExceptionMappingCompiler
    {
        return $this->defectCollecting($target->compiler);
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return FaultTolerantExceptionMappingCompiler<TReflector,TPrint,ExceptionMappingCompiler<TReflector,TPrint>>
     */
    private function defectCollecting(ExceptionMappingCompiler $compiler): FaultTolerantExceptionMappingCompiler
    {
        Assert::notInstanceOf(
            $compiler,
            FaultTolerantExceptionMappingCompiler::class,
            'Linter\'s compiler is not expected to have a fault-tolerance wrapper: debug mode never adds fault tolerance.',
        );

        return new FaultTolerantExceptionMappingCompiler($compiler, $this->errorReporter);
    }
}
