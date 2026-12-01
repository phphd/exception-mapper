<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMappingBlueprint;
use Psr\Log\LoggerInterface;
use Reflector;
use Throwable;

/**
 * Keeps broken mapping from spoiling the mapping process:
 * failure is reported, and the mapping's blueprint is skipped.
 *
 * @internal
 *
 * @template TReflector of Reflector
 * @template TPrint of ExceptionMappingBlueprint
 * @template-covariant TCompiler of ExceptionMappingCompiler<TReflector,TPrint>
 *
 * @implements ExceptionMappingCompiler<TReflector,TPrint>
 */
final class FaultTolerantExceptionMappingCompiler implements ExceptionMappingCompiler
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
    public function compile(Reflector $reflector, mixed ...$context): ?ExceptionMappingBlueprint
    {
        return $this->except($this->compiler->compile(...), $reflector, ...$context);
    }

    /** @param TPrint $blueprint */
    public function forceFullCompilation(ExceptionMappingBlueprint $blueprint, mixed ...$context): void
    {
        $this->except($this->compiler->forceFullCompilation(...), $blueprint, ...$context);
    }

    /**
     * @template TSubject of object
     * @template TResult
     *
     * @param Closure(TSubject,mixed...):TResult $closure
     * @param TSubject $subject
     *
     * @return ?TResult
     */
    private function except(Closure $closure, object $subject, mixed ...$context): mixed
    {
        try {
            return $closure($subject, ...$context);
        } catch (Throwable $compilerFailure) {
            if (null !== $this->errorReporter) {
                // One broken mapping element won't spoil the whole match model.
                $this->errorReporter->error('Exception mapping compilation failed.', [
                    'subject_class' => $subject::class,
                    'exception' => $compilerFailure,
                ]);

                return null;
            }

            throw $compilerFailure;
        }
    }
}
