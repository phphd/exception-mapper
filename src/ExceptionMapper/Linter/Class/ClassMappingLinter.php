<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class;

use Generator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Linter\Class\DefectCollector\CompilationDefectCollector;
use PhPhD\ExceptionMapper\Linter\MappingLinter;
use PhPhD\ExceptionMapper\Linter\Report\Class\ClassReport;
use PhPhD\ExceptionMapper\Linter\Report\Defect\Location\DefectLocation;
use PhPhD\ExceptionMapper\Linter\Report\Defect\MappingDefect;
use PhPhD\ExceptionMapper\Linter\Report\LintReport;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use ReflectionClass;
use ReflectionProperty;

use function iterator_to_array;
use function sprintf;

/**
 * @internal
 *
 * @implements MappingLinter<class-string,LintReport>
 */
final class ClassMappingLinter implements MappingLinter
{
    /** @api */
    public function __construct(
        /** @var ObjectExceptionMappingCompiler */
        private readonly ExceptionMappingCompiler $objectPrintCompiler,
        private readonly CompilationDefectCollector $compilationDefectCollector,
    ) {
    }

    /** @param iterable<class-string> $symbols */
    public function lint(iterable $symbols): LintReport
    {
        return new LintReport(
            iterator_to_array($reports = $this->lintClasses($symbols), preserve_keys: false),
            $reports->getReturn(),
        );
    }

    /**
     * @param iterable<class-string> $classNames
     *
     * @return Generator<int,ClassReport,never,int>
     */
    private function lintClasses(iterable $classNames): Generator
    {
        /** @var array<class-string,non-empty-list<MappingDefect>> $classDefects */
        $classDefects = [];
        $scannedSymbols = 0;

        // A linted class may yield defects of an inherited property (belongs to another class),
        // wherefore classes are linted before ClassReport is created
        foreach ($classNames as $className) {
            foreach ($this->lintClass($className) as $defect) {
                $classDefects[$defect->getLocation()
                    ->getClassName()][] = $defect;
            }

            ++$scannedSymbols;
        }

        foreach ($classDefects as $className => $defects) {
            yield new ClassReport($className, $defects);
        }

        return $scannedSymbols;
    }

    /**
     * @param class-string $className
     *
     * @return Generator<MappingDefect>
     */
    private function lintClass(string $className): Generator
    {
        $reflectionClass = new ReflectionClass($className);

        // Defect logger collects all compilation failures
        $objectBlueprint = $this->objectPrintCompiler->compile($reflectionClass);

        if (null === $objectBlueprint) {
            yield from $this->lintAbsentTryAttribute($reflectionClass);
        } else {
            $this->objectPrintCompiler->forceFullCompilation($objectBlueprint);

            yield from $this->lintStrayParentCatchAttributes($reflectionClass);
        }

        return yield from $this->compilationDefectCollector->flushDefects();
    }

    /**
     * @param ReflectionClass<object> $reflectionClass
     *
     * @return Generator<MappingDefect>
     */
    private function lintAbsentTryAttribute(ReflectionClass $reflectionClass): Generator
    {
        if (ObjectExceptionMappingCompiler::isMappedClass($reflectionClass)) {
            return;
        }

        foreach ($this->objectPrintCompiler->compilePropertyPrints($reflectionClass->getProperties()) as $propertyPrint) {
            yield MappingDefect::warning(
                'Properties declare #[Catch_] mappings, but the class is not marked with #[Try_] attribute, so it never matches.',
                DefectLocation::atProperty($propertyPrint->property),
            );
        }
    }

    /**
     * @param ReflectionClass<object> $reflectionClass
     *
     * @return Generator<MappingDefect>
     */
    private function lintStrayParentCatchAttributes(ReflectionClass $reflectionClass): Generator
    {
        for ($parent = $reflectionClass->getParentClass(); false !== $parent; $parent = $parent->getParentClass()) {
            foreach ($this->objectPrintCompiler->compilePropertyPrints($parent->getProperties(ReflectionProperty::IS_PRIVATE)) as $parentPropertyPrint) {
                yield MappingDefect::warning(
                    sprintf(
                        'Private property %s::$%s declares #[Catch_] mappings that are invisible to %s.',
                        $parent->getName(),
                        $parentPropertyPrint->property->getName(),
                        $reflectionClass->getName(),
                    ),
                    new DefectLocation($reflectionClass->getName(), $parentPropertyPrint->property->getName()),
                );
            }
        }
    }
}
