<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use InvalidArgumentException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\Deriver\ExceptionMappingCompilerHandleDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerDecoratorHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerReferenceHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingTargetCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use Psr\Log\LoggerInterface;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionProperty;
use Reflector;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @implements ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher>>>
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
        return $objectHandle->deriveCompilerWith(self::objectDeriver($this));
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler
    {
        return $propertyHandle->deriveCompilerWith(self::propertyDeriver($this));
    }

    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($cascadePropertyHandle, ExceptionMappingCompilerReferenceHandle::class);

        /** @var ExceptionMappingCompilerReferenceHandle<ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>> $cascadePropertyHandle */

        return $this->defectCollecting($cascadePropertyHandle->referencedCompiler); // not deriving the referenced compiler
    }

    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler
    {
        Assert::isInstanceOf($catchHandle, ExceptionMappingCompilerReferenceHandle::class);

        /** @var ExceptionMappingCompilerReferenceHandle<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>> $catchHandle */

        return $this->defectCollecting($catchHandle->referencedCompiler); // not deriving the referenced compiler
    }

    public function reference(ExceptionMappingCompilerReferenceHandle $reference): ExceptionMappingCompiler
    {
        // Deriving inner (property and catch) defect collecting compilers.
        return $reference->referencedCompiler->deriveWith($this);
    }

    public function decorator(ExceptionMappingCompilerDecoratorHandle $decorator): ExceptionMappingCompiler
    {
        $compiler = $decorator->innerCompiler;

        if (!$compiler instanceof FaultTolerantExceptionMappingCompiler) {
            return $decorator->apply();
        }

        /** @var FaultTolerantExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher>,ExceptionMappingCompiler<Reflector,ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher>>> $compiler */

        // Float the defect collecting compiler decorator up
        return $this->defectCollecting($decorator($compiler->compiler)->apply());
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
        if ($compiler instanceof FaultTolerantExceptionMappingCompiler) {
            throw new InvalidArgumentException("Linter's compiler is not expected to have a fault-tolerance wrapper: debug mode never adds fault tolerance.");
        }

        return new FaultTolerantExceptionMappingCompiler($compiler, $this->errorReporter);
    }

    /** @return ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>> */
    private static function objectDeriver(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompilerHandleDeriver // @phpstan-ignore missingType.generics
    {
        /** @psalm-var ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>> */
        return $deriver;
    }

    /** @return ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>> */
    private static function propertyDeriver(ExceptionMappingCompilerHandleDeriver $deriver): ExceptionMappingCompilerHandleDeriver // @phpstan-ignore missingType.generics
    {
        /** @psalm-var ExceptionMappingCompilerHandleDeriver<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>> */
        return $deriver;
    }
}
