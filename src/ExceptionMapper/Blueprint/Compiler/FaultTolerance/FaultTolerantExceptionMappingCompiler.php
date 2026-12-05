<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionWrapping\ExceptionMappingPrintCompilationFailedException;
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
 * @extends ExceptionMappingCompilerDecorator<TReflector,TPrint>
 */
final class FaultTolerantExceptionMappingCompiler extends ExceptionMappingCompilerDecorator
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $compiler,
        public readonly ?LoggerInterface $errorReporter,
    ) {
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
            if (null !== $this->errorReporter) {
                $this->errorReporter->error('Exception mapping compilation failed.', [
                    'subject_class' => $reflector::class,
                    'exception' => $compilerFailure,
                ]);

                // Keeps a single broken mapping from spoiling the whole mapping tree
                return null;
            }

            throw $compilerFailure;
        }
    }
}
