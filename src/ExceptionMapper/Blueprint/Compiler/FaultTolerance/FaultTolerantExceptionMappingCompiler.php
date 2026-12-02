<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use Psr\Log\LoggerInterface;
use Reflector;
use Throwable;

/**
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMatcherBlueprint
 * @template-covariant TCompiler of ExceptionMappingCompiler<TReflector,TPrint>
 *
 * @implements ExceptionMappingCompilerDecorator<TReflector,TPrint>
 */
final class FaultTolerantExceptionMappingCompiler implements ExceptionMappingCompilerDecorator
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
        public readonly ?LoggerInterface $errorReporter,
    ) {
    }

    /** @return self<TReflector,TPrint,ExceptionMappingCompiler<TReflector,TPrint>> */
    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): self
    {
        return new self($this->compiler->enwrap($middleware), $this->errorReporter);
    }

    /**
     * @param TReflector $reflector
     *
     * @return null|TPrint
     */
    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMatcherBlueprint
    {
        try {
            return $this->compiler->compile($reflector, ...$context);
        } catch (Throwable $compilerFailure) {
            $e = $this->compiler->compilationFailedException($compilerFailure, $reflector, ...$context);

            if (null !== $this->errorReporter) {
                $this->errorReporter->error('Exception mapping compilation failed.', [
                    'subject_class' => $reflector::class,
                    'exception' => $e,
                ]);

                // Keeps a single broken mapping from spoiling the whole mapping tree
                return null;
            }

            throw $e;
        }
    }

    /** @param TReflector $reflector */
    public function compilationFailedException(Throwable $cause, Reflector $reflector, mixed ...$context): ExceptionMappingPrintCompilationFailedException
    {
        return $this->compiler->compilationFailedException($cause, $reflector, ...$context);
    }
}
