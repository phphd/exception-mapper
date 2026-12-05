<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * @internal
 *
 * @template TReflector of Reflector
 *
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @extends ExceptionMappingCompiler<TReflector,TPrint>
 */
interface EagerExceptionMappingCompiler extends ExceptionMappingCompiler
{
    /**
     * @param TPrint $print
     *
     * @return TPrint
     */
    public function precompile(ExceptionMatcherBlueprint $print): ExceptionMatcherBlueprint;
}
