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
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\ExceptionMatchQualifiedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericNameUnion;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterDoesNotTakeExceptionTypeException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\UnregisteredExceptionMatchFormatterException;
use Psr\Container\ContainerInterface;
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
 *
 * @implements ExceptionMappingCompiler<ReflectionAttribute<Catch_<TException,TException>>,CatchExceptionMatcherBlueprint<TException>>
 */
final class CatchExceptionMappingCompiler implements ExceptionMappingCompiler
{
    /** @api */
    public function __construct(
        /** @var MatchConditionCompiler<TException> */
        private readonly MatchConditionCompiler $matchConditionCompiler,
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<TException,mixed>>,ExceptionMatchFormatter<TException,mixed>> */
        private readonly ContainerInterface $exceptionFormatterRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<TException,mixed>>,ExceptionMatchFormatterClassGenericNameUnion> */
        private readonly ContainerInterface $formatterClassGenericNameRegistry,
    ) {
    }

    public function deriveWith(ExceptionMappingCompilerDeriver $deriver): ExceptionMappingCompiler
    {
        /** @var ExceptionMappingCompiler<ReflectionAttribute<Catch_<TException,TException>>,CatchExceptionMatcherBlueprint<TException>> */
        return $deriver->catch(target($this));
    }

    /** @param ReflectionAttribute<Catch_<TException,TException>> $reflector */
    public function wrapException(Throwable $exception, Reflector $reflector, ?ReflectionProperty $property = null): CatchExceptionMappingPrintCompilationFailedException
    {
        Assert::notNull($property);

        return new CatchExceptionMappingPrintCompilationFailedException($property, $exception);
    }

    /**
     * @param ReflectionAttribute<Catch_<TException,TException>> $reflector
     *
     * @return CatchExceptionMatcherBlueprint<TException>
     */
    public function compile(Reflector $reflector, ?ReflectionProperty $property = null): CatchExceptionMatcherBlueprint
    {
        Assert::notNull($property);

        return new CatchExceptionMatcherBlueprint(
            $this->compileMatchConditionPrint($property, $catch = $this->instantiateCatch($reflector)),
            $this->compileExceptionMatchFormatter($catch),
            $catch->getMessage(),
        );
    }

    /**
     * @param CatchExceptionMatcherBlueprint<TException> $print
     *
     * @return CatchExceptionMatcherBlueprint<TException>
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

        /** @var class-string<CompositeMatchConditionCompiler<TException>> $compositeConditionCompiler */
        $compositeConditionCompiler = CompositeMatchConditionCompiler::class; // @phpstan-ignore varTag.nativeType

        return new CatchExceptionMatcherBlueprint(
            $compositeConditionCompiler::materialize($print->conditionPrint),
            $print->formatterId,
            $print->messageTemplate,
        );
    }

    /**
     * @param CatchExceptionMatcherBlueprint<TException> $print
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

    /**
     * @param ReflectionAttribute<Catch_<TException,TException>> $reflector
     *
     * @return Catch_<TException,TException>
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
     * @param Catch_<TException,TException> $catch
     *
     * @return MatchConditionBlueprint<TException>
     */
    private function compileMatchConditionPrint(ReflectionProperty $property, Catch_ $catch): MatchConditionBlueprint
    {
        $conditionPrint = $this->matchConditionCompiler->compile($property, $catch);

        Assert::notNull($conditionPrint, 'Condition compiler must produce a blueprint.');

        if ($conditionPrint instanceof PreCompiledMatchConditionBlueprint && $conditionPrint->instantiateFor() instanceof FalseCondition) {
            throw new LogicException('#[Catch_] match condition is pre-compiled to false, so it never matches.');
        }

        return $conditionPrint;
    }

    /**
     * @param Catch_<TException,TException> $catch
     *
     * @phpstan-return ?class-string<ExceptionMatchFormatter<TException,mixed>>
     *
     * @psalm-return ?class-string<ExceptionMatchFormatter>
     */
    private function compileExceptionMatchFormatter(Catch_ $catch): ?string
    {
        $formatterId = $catch->getFormat();

        if (null === $formatterId) {
            return null;
        }

        if (null !== $e = $this->formatterIsNotRegistered($formatterId)) {
            throw $e;
        }

        if (null !== $e = $this->formatterDoesNotTakeExceptionType($formatterId, $catch->getExceptionClass())) {
            throw $e;
        }

        return $formatterId;
    }

    /** @param class-string<ExceptionMatchFormatter<TException,mixed>> $formatterId */
    private function formatterIsNotRegistered(string $formatterId): ?UnregisteredExceptionMatchFormatterException
    {
        $qualifiedFormatter = new ExceptionMatchQualifiedFormatter($this->exceptionFormatterRegistry);

        return $qualifiedFormatter->formatterIsNotRegistered($formatterId);
    }

    /**
     * @param class-string<ExceptionMatchFormatter<TException,mixed>> $formatterId
     * @param class-string<TException> $exceptionClass
     *
     * @return ?ExceptionMatchFormatterDoesNotTakeExceptionTypeException<TException>
     */
    private function formatterDoesNotTakeExceptionType(string $formatterId, string $exceptionClass): ?ExceptionMatchFormatterDoesNotTakeExceptionTypeException
    {
        $formatterClassGenericNameUnion = $this->getFormatterClassGenericNameUnion($formatterId);

        if (null === $doesNotTakeException = $formatterClassGenericNameUnion->doesNotTakeException($exceptionClass)) {
            return null;
        }

        return new ExceptionMatchFormatterDoesNotTakeExceptionTypeException($formatterId, $doesNotTakeException);
    }

    /** @param class-string<ExceptionMatchFormatter<TException,mixed>> $formatterId */
    private function getFormatterClassGenericNameUnion(string $formatterId): ExceptionMatchFormatterClassGenericNameUnion
    {
        return $this->formatterClassGenericNameRegistry->get($formatterId);
    }
}
