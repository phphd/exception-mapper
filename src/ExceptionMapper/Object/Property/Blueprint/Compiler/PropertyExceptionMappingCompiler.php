<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Blueprint\Compiler;

use Generator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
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

use function is_array;
use function iterator_to_array;
use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\reference;
use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\target;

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

    public function deriveWith(ExceptionMappingCompilerDeriver $deriver): ExceptionMappingCompiler
    {
        return $deriver->property(target(new self(
            $deriver->catch(reference($this->catchCompiler)), // @phpstan-ignore argument.type (https://github.com/phpstan/phpstan-src/pull/7518)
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

    /** @param PropertyExceptionMatcherBlueprint $print */
    public function materialize(ExceptionMatcherBlueprint $print): PropertyExceptionMatcherBlueprint
    {
        if (is_array($print->catchPrints)) {
            return $print;
        }

        return new PropertyExceptionMatcherBlueprint(
            $print->property,
            iterator_to_array($this->materializeCatchPrints($print->catchPrints), preserve_keys: false),
        );
    }

    /**
     * @param iterable<CatchExceptionMatcherBlueprint<Throwable>> $catchPrints
     *
     * @return Generator<int,CatchExceptionMatcherBlueprint<Throwable>>
     */
    private function materializeCatchPrints(iterable $catchPrints): Generator
    {
        foreach ($catchPrints as $catchPrint) {
            yield $this->catchCompiler->materialize($catchPrint);
        }
    }
}
