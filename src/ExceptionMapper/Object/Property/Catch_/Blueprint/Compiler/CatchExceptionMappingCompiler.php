<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler;

use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\CatchExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Exception\CatchAttributeInstantiationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Blueprint\Compiler\Exception\CatchExceptionMappingPrintCompilationFailedException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\PreCompiledMatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Bool\FalseCondition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Compiler\ExceptionMatchFormatterCompiler;
use ReflectionAttribute;
use ReflectionProperty;
use Reflector;
use Throwable;
use Webmozart\Assert\Assert;

use function is_array;
use function PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\target;

/**
 * @internal
 *
 * @template TException of Throwable = Throwable
 * @template TResult = mixed
 *
 * @implements ExceptionMappingCompiler<ReflectionAttribute<Catch_<TException,TException,TResult>>,CatchExceptionMatcherBlueprint<TException,TResult>>
 */
final class CatchExceptionMappingCompiler implements ExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var MatchConditionCompiler<TException> */
        private readonly MatchConditionCompiler $matchConditionCompiler,
        /** @var ExceptionMatchFormatterCompiler<TException,TResult> */
        private readonly ExceptionMatchFormatterCompiler $formatterCompiler,
    ) {
    }

    /** @psalm-suppress InvalidArgument - Psalm doesn't cascade the covariance */
    public function deriveWith(ExceptionMappingCompilerDeriver $deriver): ExceptionMappingCompiler
    {
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<TException,TException,TResult>>,CatchExceptionMatcherBlueprint<TException,TResult>> */
        return $deriver->catch(target($this));
    }

    /** @param ReflectionAttribute<Catch_<TException,TException,TResult>> $reflector */
    public function wrapException(Throwable $exception, Reflector $reflector, ?ReflectionProperty $property = null): CatchExceptionMappingPrintCompilationFailedException
    {
        Assert::notNull($property);

        return new CatchExceptionMappingPrintCompilationFailedException($property, $exception);
    }

    /**
     * @param ReflectionAttribute<Catch_<TException,TException,TResult>> $reflector
     *
     * @return CatchExceptionMatcherBlueprint<TException,TResult>
     */
    public function compile(Reflector $reflector, ?ReflectionProperty $property = null): CatchExceptionMatcherBlueprint
    {
        Assert::notNull($property);

        return new CatchExceptionMatcherBlueprint(
            $this->compileMatchConditionPrint($property, $catch = $this->instantiateCatch($reflector)),
            $this->formatterCompiler->compile($catch),
        );
    }

    /**
     * @param ReflectionAttribute<Catch_<TException,TException,TResult>> $reflector
     *
     * @return Catch_<TException,TException,TResult>
     */
    private function instantiateCatch(ReflectionAttribute $reflector): Catch_
    {
        try {
            return $reflector->newInstance();
        } catch (Throwable $e) {
            throw new CatchAttributeInstantiationFailedException($e);
        }
    }

    /**
     * @param Catch_<TException,TException,TResult> $catch
     *
     * @return MatchConditionBlueprint<TException>
     */
    private function compileMatchConditionPrint(ReflectionProperty $property, Catch_ $catch): MatchConditionBlueprint
    {
        $conditionPrint = $this->matchConditionCompiler->compile($property, $catch);

        Assert::notNull($conditionPrint, 'Condition compiler must produce a blueprint.');

        if (PreCompiledMatchConditionBlueprint::isPreCompiled($conditionPrint) && $conditionPrint->instantiateFor() instanceof FalseCondition) {
            throw new LogicException('#[Catch_] match condition is pre-compiled to false, so it never matches.');
        }

        return $conditionPrint;
    }

    /**
     * @param CatchExceptionMatcherBlueprint<TException,TResult> $print
     *
     * @return CatchExceptionMatcherBlueprint<TException,TResult>
     */
    public function materialize(ExceptionMatcherBlueprint $print): CatchExceptionMatcherBlueprint
    {
        if (null !== $isNotCompositeConditionPrint = $this->isConditionPrintNotComposite($print)) {
            throw $isNotCompositeConditionPrint;
        }

        /* @noinspection PhpPossiblePolymorphicInvocationInspection */
        if (is_array($print->conditionPrint->prints)) {
            return $print;
        }

        return new CatchExceptionMatcherBlueprint(
            CompositeMatchConditionCompiler::materialize($print->conditionPrint),
            $print->formatter,
        );
    }

    /**
     * @param CatchExceptionMatcherBlueprint<TException,TResult> $print
     *
     * @phpstan-assert-if-false CompositeMatchConditionBlueprint<TException> $print->conditionPrint
     * @psalm-assert CompositeMatchConditionBlueprint<TException> $print->conditionPrint
     */
    private function isConditionPrintNotComposite(CatchExceptionMatcherBlueprint $print): ?LogicException
    {
        if ($print->conditionPrint instanceof CompositeMatchConditionBlueprint) {
            return null;
        }

        return new LogicException('#[Catch_] condition print is not composite, so it cannot be materialized');
    }
}
