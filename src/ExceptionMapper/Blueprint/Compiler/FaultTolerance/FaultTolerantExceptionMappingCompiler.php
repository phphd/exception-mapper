<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance;

use Closure;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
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
        return $this->except($this->compiler->compile(...), $reflector, ...$context);
    }

    /** @param TPrint $blueprint */
    public function forceFullCompilation(ExceptionMatcherBlueprint $blueprint, mixed ...$context): void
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
                $this->errorReporter->error('Exception mapping compilation failed.', [
                    'subject_class' => $subject::class,
                    'exception' => $compilerFailure,
                ]);

                // Keeps a single broken mapping from spoiling the whole mapping tree
                return null;
            }

            throw $compilerFailure;
        }
    }
}
