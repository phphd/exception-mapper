<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Blueprint\CascadePropertyExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionProperty;
use Throwable;

use function interface_exists;

// load the factory functions
interface_exists(ExceptionMappingCompilerNode::class);

/**
 * @internal
 *
 * @template TDerivendCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerDeriver
{
    /**
     * @param TDerivendCompiler $compiler
     *
     * @return TDerivendCompiler
     */
    public function deriveCompilerFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>> $objectCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionClass<object>,ObjectExceptionMatcherBlueprint<object>>
     */
    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>> $propertyCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint>
     */
    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>> $cascadePropertyCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionProperty,CascadePropertyExceptionMatcherBlueprint>
     */
    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerNode<ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>> $catchCompiler
     *
     * @return ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>
     */
    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler;
}
