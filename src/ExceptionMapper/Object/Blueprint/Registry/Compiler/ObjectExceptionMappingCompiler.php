<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler;

use Generator;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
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

/**
 * @internal
 *
 * @implements ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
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

    /** @param ReflectionClass<object> $reflectionClass */
    public static function isMappedClass(ReflectionClass $reflectionClass): bool
    {
        return [] !== $reflectionClass->getAttributes(Try_::class);
    }

    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): ExceptionMappingCompiler
    {
        return new self(
            $middleware->wrap($this->propertyCompiler->enwrap($middleware)),
            $middleware->wrap($this->cascadePropertyCompiler->enwrap($middleware)),
        );
    }

    /** @param ReflectionClass<object> $reflector */
    public function compile(Reflector $reflector): ?ObjectExceptionMatcherBlueprint
    {
        try {
            return $this->doCompile($reflector);
        } catch (Throwable $e) {
            throw new ObjectExceptionMappingPrintCompilationFailedException($reflector, $e);
        }
    }

    /** @param ObjectExceptionMatcherBlueprint<object> $blueprint */
    public function forceFullCompilation(ExceptionMatcherBlueprint $blueprint): void
    {
        try {
            foreach ($blueprint->catchPropertyPrints as $propertyPrint) {
                $this->propertyCompiler->forceFullCompilation($propertyPrint);
            }
        } catch (Throwable $e) {
            throw new ObjectExceptionMappingPrintCompilationFailedException(new ReflectionClass($blueprint->className), $e);
        }

        try {
            foreach ($blueprint->cascadePropertyPrints as $cascadePrint) {
                $this->cascadePropertyCompiler->forceFullCompilation($cascadePrint);
            }
        } catch (Throwable $e) {
            throw new ObjectExceptionMappingPrintCompilationFailedException(new ReflectionClass($blueprint->className), $e);
        }
    }

    /**
     * @param ReflectionClass<object> $reflectionClass
     *
     * @return ?ObjectExceptionMatcherBlueprint<object>
     */
    private function doCompile(ReflectionClass $reflectionClass): ?ObjectExceptionMatcherBlueprint
    {
        if (!self::isMappedClass($reflectionClass)) {
            return null;
        }

        if ($reflectionClass->isAbstract()) {
            throw new LogicException('#[Try_] on an abstract class has no effect: the attribute is not inherited by the subclasses.');
        }

        $className = $reflectionClass->getName();

        $objectPrint = new ObjectExceptionMatcherBlueprint(
            $className,
            new MemoizingIteratorAggregate($this->compilePropertyPrints($properties = $reflectionClass->getProperties())),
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
}
