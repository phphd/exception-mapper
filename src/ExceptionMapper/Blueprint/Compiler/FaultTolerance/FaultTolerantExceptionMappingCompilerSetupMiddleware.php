<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Psr\Log\LoggerInterface;
use Reflector;

/** @deprecated */
final class FaultTolerantExceptionMappingCompilerSetupMiddleware implements ExceptionMappingCompilerMiddleware
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
    ) {
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMatcherBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return ExceptionMappingCompilerDecorator<TReflector,TPrint>
     */
    public function wrap(ExceptionMappingCompiler $compiler): ExceptionMappingCompilerDecorator
    {
        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->with($this);
        }

        return new FaultTolerantExceptionMappingCompiler($compiler->with($this), $this->errorReporter);
    }
}
