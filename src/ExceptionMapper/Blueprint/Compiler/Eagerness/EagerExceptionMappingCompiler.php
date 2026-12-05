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
 * @template TPrint of ExceptionMatcherBlueprint
 */
interface EagerExceptionMappingCompiler
{
    /**
     * @param TPrint $print
     *
     * @return TPrint
     */
    public function precompile(ExceptionMatcherBlueprint $print): ExceptionMatcherBlueprint;
}
