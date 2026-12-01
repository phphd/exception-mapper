<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler;

use Generator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler\Exception\PropertyExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMappingBlueprint;
use PhPhD\ExceptionMapper\Util\Iterator\IsEmptyIterable;
use PhPhD\ExceptionMapper\Util\Iterator\MemoizingIteratorAggregate;
use ReflectionAttribute;
use ReflectionProperty;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMappingBlueprint>
 */
final class PropertyExceptionMappingCompiler implements ExceptionMappingCompiler
{
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMappingBlueprint<Throwable>> */
        public readonly ExceptionMappingCompiler $catchCompiler,
    ) {
    }

    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): ExceptionMappingCompiler
    {
        return $middleware->wrap(new self($this->catchCompiler->enwrap($middleware)));
    }

    /** @param ReflectionProperty $reflector */
    public function compile(Reflector $reflector): ?PropertyExceptionMappingBlueprint
    {
        try {
            return $this->doCompile($reflector);
        } catch (Throwable $e) {
            throw new PropertyExceptionMappingPrintCompilationFailedException($reflector, $e);
        }
    }

    /** @param PropertyExceptionMappingBlueprint $blueprint */
    public function forceFullCompilation(ExceptionMappingBlueprint $blueprint): void
    {
        try {
            /** @psalm-suppress TooManyArguments */
            foreach ($blueprint->catchPrints as $catchPrint) {
                $this->catchCompiler->forceFullCompilation($catchPrint, $blueprint->property); // @phpstan-ignore arguments.count
            }
        } catch (Throwable $e) {
            throw new PropertyExceptionMappingPrintCompilationFailedException($blueprint->property, $e);
        }
    }

    private function doCompile(ReflectionProperty $property): ?PropertyExceptionMappingBlueprint
    {
        $catchPrints = new MemoizingIteratorAggregate($this->compileCatchPrints($property));

        $propertyPrint = new PropertyExceptionMappingBlueprint($property, $catchPrints);

        if ((new IsEmptyIterable($propertyPrint->catchPrints))()) {
            return null;
        }

        return $propertyPrint;
    }

    /**
     * @psalm-suppress UnnecessaryVarAnnotation
     *
     * @return Generator<int,CatchExceptionMappingBlueprint<Throwable>>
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
