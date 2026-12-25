<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Exception\ExceptionMatchFormatterDoesNotTakeExceptionTypeException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Exception\UnregisteredExceptionMatchFormatterException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericNameUnion;
use Psr\Container\ContainerInterface;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 * @template TResult
 *
 * @implements ExceptionMatchFormatter<TException,TResult>
 */
final class QualifiedExceptionMatchFormatter implements ExceptionMatchFormatter
{
    public function __construct(
        /** @var class-string<ExceptionMatchFormatter<covariant TException,TResult>> */
        private readonly string $formatterId,
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult>>,ExceptionMatchFormatter<TException,TResult>> */
        private readonly ContainerInterface $formatterRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult>>,ExceptionMatchFormatterClassGenericNameUnion> */
        private readonly ContainerInterface $formatterClassGenericNameRegistry,
    ) {
        if (null !== $e = $this->isNotRegistered($formatterId)) {
            throw $e;
        }
    }

    /** @return TResult */
    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatterRegistry->get($this->formatterId)->format($exceptionMatch);
    }

    /** @param class-string<ExceptionMatchFormatter<covariant TException,TResult>> $formatterId */
    private function isNotRegistered(string $formatterId): ?UnregisteredExceptionMatchFormatterException
    {
        if ($this->formatterRegistry->has($formatterId)) {
            return null;
        }

        return new UnregisteredExceptionMatchFormatterException($formatterId);
    }

    /**
     * @param class-string<TException> $exceptionClass
     *
     * @return ?ExceptionMatchFormatterDoesNotTakeExceptionTypeException<TException>
     */
    public function doesNotTakeExceptionType(string $exceptionClass): ?ExceptionMatchFormatterDoesNotTakeExceptionTypeException
    {
        $formatterClassGenericNameUnion = $this->formatterClassGenericNameRegistry->get($this->formatterId);

        if (null === $doesNotTakeException = $formatterClassGenericNameUnion->doesNotTakeException($exceptionClass)) {
            return null;
        }

        return new ExceptionMatchFormatterDoesNotTakeExceptionTypeException($this->formatterId, $doesNotTakeException);
    }
}
