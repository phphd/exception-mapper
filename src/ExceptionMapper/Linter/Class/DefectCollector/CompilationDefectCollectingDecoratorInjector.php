<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Class\DefectCollector;

use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerDecorator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerTransformer;
use PhPhD\ExceptionMapper\Blueprint\Compiler\FaultTolerance\FaultTolerantExceptionMappingCompiler;
use Psr\Log\LoggerInterface;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @template TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerTransformer<TCompiler>
 */
final class CompilationDefectCollectingDecoratorInjector implements ExceptionMappingCompilerTransformer
{
    /** @api */
    public function __construct(
        private readonly ?LoggerInterface $errorReporter,
        private readonly bool $isRootCall = true,
    ) {
    }

    public function intermediaryMiddleware(): self
    {
        return new self($this->errorReporter, false);
    }

    public function rootMiddleware(): self
    {
        return new self($this->errorReporter, true);
    }

    public function __invoke(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if ($this->isRootCall) {
            return new FaultTolerantExceptionMappingCompiler($compiler->transformedWith($this->intermediaryMiddleware()), $this->errorReporter);
        }

        if ($compiler instanceof ExceptionMappingCompilerDecorator) {
            return $compiler->transformedWith($this);
        }

        return $compiler->transformedWith($this->rootMiddleware());
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        if (!$objectCompiler->isReference()) {
            return $objectCompiler->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler(
            // Transforming down: wrapping property compiler
            $objectCompiler->getCompiler()->transformedWith($this),
            $this->errorReporter,
        );
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        if (!$propertyCompiler->isReference()) {
            return $propertyCompiler->getCompiler();
        }

        return new FaultTolerantExceptionMappingCompiler(
            // Transforming down: wrapping catch compiler
            $propertyCompiler->getCompiler()->transformedWith($this),
            $this->errorReporter,
        );
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        Assert::true($cascadePropertyCompiler->isReference());

        return new FaultTolerantExceptionMappingCompiler(
            $cascadePropertyCompiler->getCompiler(), // not following the reference down
            $this->errorReporter,
        );
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        Assert::true($catchCompiler->isReference());

        return new FaultTolerantExceptionMappingCompiler(
            $catchCompiler->getCompiler(), // not following the reference down
            $this->errorReporter,
        );
    }
}
