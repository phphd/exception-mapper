<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler;

use Generator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerPivotNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Util\Iterator\IsEmptyIterable;
use PhPhD\ExceptionMapper\Util\Iterator\MemoizingIteratorAggregate;
use ReflectionAttribute;
use ReflectionProperty;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
 */
final class PropertyExceptionMappingCompiler implements ExceptionMappingCompiler
{
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>> */
        public readonly ExceptionMappingCompiler $catchCompiler,
    ) {
    }

    public function derivativeOf(ExceptionMappingCompilerDerivator $derivator): ExceptionMappingCompiler
    {
        return $derivator->visitProperty(new ExceptionMappingCompilerPivotNode(new self(
            $derivator->visitCatch(new ExceptionMappingCompilerReferenceNode($this->catchCompiler)),
        )));
    }

    /** @param ReflectionProperty $reflector */
    public function wrapException(Throwable $exception, Reflector $reflector): PropertyExceptionMappingPrintCompilationFailedException
    {
        return new PropertyExceptionMappingPrintCompilationFailedException($reflector, $exception);
    }

    /** @param ReflectionProperty $reflector */
    public function compile(Reflector $reflector): ?PropertyExceptionMatcherBlueprint
    {
        $catchPrints = new MemoizingIteratorAggregate($this->compileCatchPrints($reflector));

        $propertyPrint = new PropertyExceptionMatcherBlueprint($reflector, $catchPrints);

        if ((new IsEmptyIterable($propertyPrint->catchPrints))()) {
            return null;
        }

        return $propertyPrint;
    }

    /**
     * @psalm-suppress UnnecessaryVarAnnotation
     *
     * @return Generator<int,CatchExceptionMatcherBlueprint<Throwable>>
     */
    private function compileCatchPrints(ReflectionProperty $property): Generator
    {
        /** @phpstan-var ReflectionAttribute<Catch_<Throwable,Throwable>> $catchAttribute */
        foreach ($property->getAttributes(Catch_::class) as $catchAttribute) {
            /** @psalm-suppress TooManyArguments */
            if (null !== $catchPrint = $this->catchCompiler->compile($catchAttribute, $property)) { // @phpstan-ignore arguments.count
                yield $catchPrint;
            }
        }
    }
}
