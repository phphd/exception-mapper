<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Eager;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\CatchExceptionMappingCompiler;
use Webmozart\Assert\Assert;

/** @internal */
final class CatchEagerExceptionMappingCompilerDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    public function transform(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->withTransformation($this);
        }

        Assert::isInstanceOf($compiler, CatchExceptionMappingCompiler::class);

        return new CatchEagerExceptionMappingCompiler($compiler);
    }
}
