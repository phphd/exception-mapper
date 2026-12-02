<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Reflector;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 *
 * @extends ExceptionMappingCompiler<TReflector,TPrint>
 */
interface ExceptionMappingCompilerDecorator extends ExceptionMappingCompiler
{
    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint;

    /** @param TPrint $blueprint */
    public function forceFullCompilation(ExceptionMatcherBlueprint $blueprint, mixed ...$context): void;
}
