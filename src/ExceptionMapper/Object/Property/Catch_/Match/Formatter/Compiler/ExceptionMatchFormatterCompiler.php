<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Compiler;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\ExceptionMatchQualifiedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericNameUnion;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterDoesNotTakeExceptionTypeException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\UnregisteredExceptionMatchFormatterException;
use Psr\Container\ContainerInterface;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 */
final class ExceptionMatchFormatterCompiler
{
    /** @api */
    public function __construct(
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,mixed>>,ExceptionMatchFormatter<TException,mixed>> */
        private readonly ContainerInterface $exceptionFormatterRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<TException,mixed>>,ExceptionMatchFormatterClassGenericNameUnion> */
        private readonly ContainerInterface $formatterClassGenericNameRegistry,
    ) {
    }

    /**
     * @param Catch_<TException,TException> $catch
     *
     * @return ?class-string<ExceptionMatchFormatter<TException,mixed>>
     */
    public function compile(Catch_ $catch): ?string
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
