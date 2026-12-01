<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMappingBlueprint;
use Psr\Log\LoggerInterface;
use Reflector;

/** @internal */
final class FaultTolerantExceptionMappingCompilerMiddleware implements ExceptionMappingCompilerMiddleware
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
    ) {
    }

    /**
     * @template TReflector of Reflector
     * @template TPrint of ExceptionMappingBlueprint
     *
     * @param ExceptionMappingCompiler<TReflector,TPrint> $compiler
     *
     * @return FaultTolerantExceptionMappingCompiler<TReflector,TPrint,ExceptionMappingCompiler<TReflector,TPrint>>
     */
    public function wrap(ExceptionMappingCompiler $compiler): FaultTolerantExceptionMappingCompiler
    {
        return new FaultTolerantExceptionMappingCompiler($compiler, $this->errorReporter);
    }
}
