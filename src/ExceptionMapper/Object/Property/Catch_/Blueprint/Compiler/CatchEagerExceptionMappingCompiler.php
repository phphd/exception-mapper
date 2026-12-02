<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler;

use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Eagerness\EagerExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompilerMiddleware;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionBlueprint;
use ReflectionAttribute;
use Reflector;
use Throwable;

use function iterator_to_array;

/**
 * @internal
 *
 * @implements EagerExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>>
 */
final class CatchEagerExceptionMappingCompiler implements EagerExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<Throwable,Throwable>>,CatchExceptionMatcherBlueprint<Throwable>> */
        private readonly ExceptionMappingCompiler $compiler,
    ) {
    }

    public function enwrap(ExceptionMappingCompilerMiddleware $middleware): self
    {
        return new self($this->compiler->enwrap($middleware));
    }

    /** @param ReflectionAttribute<Catch_<Throwable,Throwable>> $reflector */
    public function compile(Reflector $reflector, mixed ...$context): ?CatchExceptionMatcherBlueprint
    {
        if (null === $catchPrint = $this->compiler->compile($reflector, ...$context)) {
            return null;
        }

        return $this->precompile($catchPrint);
    }

    /**
     * @param CatchExceptionMatcherBlueprint<Throwable> $print
     *
     * @return CatchExceptionMatcherBlueprint<Throwable>
     */
    public function precompile(ExceptionMatcherBlueprint $print): CatchExceptionMatcherBlueprint
    {
        $conditionPrint = $print->conditionPrint;

        if (!$conditionPrint instanceof CompositeMatchConditionBlueprint) {
            throw new LogicException('#[Catch_] condition print is not composite, so it cannot be pre-compiled');
        }

        $leafPrints = iterator_to_array($conditionPrint->getLeafPrints(), preserve_keys: false);

        if ([] === $leafPrints) {
            throw new LogicException('#[Catch_] condition is compiled to an empty condition, so it matches any exception');
        }

        return new CatchExceptionMatcherBlueprint(
            new CompositeMatchConditionBlueprint($leafPrints),
            $print->formatterId,
            $print->messageTemplate,
        );
    }

    /** @param ReflectionAttribute<Catch_<Throwable,Throwable>> $reflector */
    public function compilationFailedException(Throwable $cause, Reflector $reflector, mixed ...$context): ExceptionMappingPrintCompilationFailedException
    {
        return $this->compiler->compilationFailedException($cause, $reflector, ...$context);
    }
}
