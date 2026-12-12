<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler;

use Generator;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Exception\ObjectExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Type\PropertyType;
use PhPhD\ExceptionMapper\Object\Property\Type\Specification\SelfType;
use PhPhD\ExceptionMapper\Object\Try_;
use PhPhD\ExceptionMapper\Util\Iterator\IsEmptyIterable;
use PhPhD\ExceptionMapper\Util\Iterator\MemoizingIteratorAggregate;
use ReflectionClass;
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
 * @template T of object = object
 *
 * @implements ExceptionMappingCompiler<ReflectionClass<T>,ObjectExceptionMatcherBlueprint<T>>
 */
final class ObjectExceptionMappingCompiler implements ExceptionMappingCompiler
{
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $propertyCompiler,
        /** @var ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $cascadePropertyCompiler,
    ) {
    }

    public function deriveWith(ExceptionMappingCompilerDeriver $deriver): ExceptionMappingCompiler
    {
        /** @var ExceptionMappingCompiler<ReflectionClass<T>,ObjectExceptionMatcherBlueprint<T>> */
        return $deriver->object(target(new self(
            $deriver->property(reference($this->propertyCompiler)),
            $deriver->cascadeProperty(reference($this->cascadePropertyCompiler)),
        )));
    }

    /** @param ReflectionClass<object> $reflectionClass */
    public static function isMappedClass(ReflectionClass $reflectionClass): bool
    {
        return [] !== $reflectionClass->getAttributes(Try_::class);
    }

    /** @param ReflectionClass<T> $reflector */
    public function wrapException(Throwable $exception, Reflector $reflector): ObjectExceptionMappingPrintCompilationFailedException
    {
        return new ObjectExceptionMappingPrintCompilationFailedException($reflector, $exception);
    }

    /**
     * @param ReflectionClass<T> $reflector
     *
     * @return ?ObjectExceptionMatcherBlueprint<T>
     */
    public function compile(Reflector $reflector): ?ObjectExceptionMatcherBlueprint
    {
        if (!self::isMappedClass($reflector)) {
            return null;
        }

        if ($reflector->isAbstract()) {
            throw new LogicException('#[Try_] on an abstract class has no effect: the attribute is not inherited by the subclasses.');
        }

        $className = $reflector->getName();

        $objectPrint = new ObjectExceptionMatcherBlueprint(
            $className,
            new MemoizingIteratorAggregate($this->compilePropertyPrints($properties = $reflector->getProperties())),
            new MemoizingIteratorAggregate($this->compileCascadePropertyPrints($properties)),
        );

        /** @noinspection PhpConditionAlreadyCheckedInspection */
        if ((new IsEmptyIterable($objectPrint->catchPropertyPrints))()
            && (new IsEmptyIterable(self::cascadeNonSelfPropertyPrints($objectPrint)))()) {
            throw new LogicException('#[Try_] class does not define any #[Catch_] mappings and no cascade matchable properties, so it never matches.');
        }

        return $objectPrint;
    }

    /**
     * @internal
     *
     * @param list<ReflectionProperty> $reflectionProperties
     *
     * @return Generator<int,PropertyExceptionMatcherBlueprint>
     */
    public function compilePropertyPrints(array $reflectionProperties): Generator
    {
        foreach ($reflectionProperties as $reflectionProperty) {
            if (null !== $propertyPrint = $this->propertyCompiler->compile($reflectionProperty)) {
                yield $propertyPrint;
            }
        }
    }

    /**
     * @param list<ReflectionProperty> $reflectionProperties
     *
     * @return Generator<int,CascadePropertyExceptionMatcherBlueprint>
     */
    private function compileCascadePropertyPrints(array $reflectionProperties): Generator
    {
        foreach ($reflectionProperties as $reflectionProperty) {
            if (null !== $cascadePropertyPrint = $this->cascadePropertyCompiler->compile($reflectionProperty)) {
                yield $cascadePropertyPrint;
            }
        }
    }

    /**
     * @param ObjectExceptionMatcherBlueprint<object> $objectPrint
     *
     * @return Generator<int,CascadePropertyExceptionMatcherBlueprint>
     */
    private static function cascadeNonSelfPropertyPrints(ObjectExceptionMatcherBlueprint $objectPrint): Generator
    {
        $selfType = new SelfType($objectPrint->className);

        foreach ($objectPrint->cascadePropertyPrints as $cascadePropertyPrint) {
            $propertyType = new PropertyType($cascadePropertyPrint->property->getType());

            if (true === ($propertyType->namedTypeTakes($selfType) ?? $propertyType->intersectionTypeTakes($selfType))) {
                continue;
            }

            yield $cascadePropertyPrint;
        }
    }

    /**
     * @param ObjectExceptionMatcherBlueprint<T> $print
     *
     * @return ObjectExceptionMatcherBlueprint<T>
     */
    public function materialize(ExceptionMatcherBlueprint $print): ObjectExceptionMatcherBlueprint
    {
        if (!is_array($print->catchPropertyPrints)) {
            $catchPropertyPrints = iterator_to_array(
                $this->materializeCatchPropertyPrints($print->catchPropertyPrints),
                preserve_keys: false,
            );
        }

        if (!is_array($print->cascadePropertyPrints)) {
            $cascadePropertyPrints = iterator_to_array(
                $this->materializeCascadePropertyPrints($print->cascadePropertyPrints),
                preserve_keys: false,
            );
        }

        if (!isset($catchPropertyPrints) && !isset($cascadePropertyPrints)) {
            return $print;
        }

        return new ObjectExceptionMatcherBlueprint(
            $print->className,
            $catchPropertyPrints ?? $print->catchPropertyPrints,
            $cascadePropertyPrints ?? $print->cascadePropertyPrints,
        );
    }

    /**
     * @param iterable<PropertyExceptionMatcherBlueprint> $catchPropertyPrints
     *
     * @return Generator<int,PropertyExceptionMatcherBlueprint>
     */
    private function materializeCatchPropertyPrints(iterable $catchPropertyPrints): Generator
    {
        foreach ($catchPropertyPrints as $catchPropertyPrint) {
            yield $this->propertyCompiler->materialize($catchPropertyPrint);
        }
    }

    /**
     * @param iterable<CascadePropertyExceptionMatcherBlueprint> $cascadePropertyPrints
     *
     * @return Generator<int,CascadePropertyExceptionMatcherBlueprint>
     */
    private function materializeCascadePropertyPrints(iterable $cascadePropertyPrints): Generator
    {
        foreach ($cascadePropertyPrints as $cascadePropertyPrint) {
            yield $this->cascadePropertyCompiler->materialize($cascadePropertyPrint);
        }
    }
}
