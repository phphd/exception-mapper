<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\Compiler\ObjectExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Object\Property\Blueprint\PropertyExceptionMatcherBlueprint;
use ReflectionProperty;
use Webmozart\Assert\Assert;

/** @internal */
final class ObjectEagerExceptionMappingCompilerSetupMiddleware implements ExceptionMappingCompilerMiddleware
{
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionProperty,PropertyExceptionMatcherBlueprint> */
        public readonly ExceptionMappingCompiler $propertyEagerCompiler,
    ) {
    }

    public function wrap(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->with($this);
        }

        Assert::isInstanceOf($compiler,ObjectExceptionMappingCompiler::class);

        return new ObjectEagerExceptionMappingCompiler(new ObjectExceptionMappingCompiler(
            $this->propertyEagerCompiler,
            $compiler->cascadePropertyCompiler,
        ));
    }
}
