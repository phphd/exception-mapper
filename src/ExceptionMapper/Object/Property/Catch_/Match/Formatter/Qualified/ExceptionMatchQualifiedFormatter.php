<?php

/** @noinspection PhpDocMissingThrowsInspection */

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use Psr\Container\ContainerInterface;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @template TResult of mixed
 *
 * @implements ExceptionMatchFormatter<TException,TResult>
 */
final class ExceptionMatchQualifiedFormatter implements ExceptionMatchFormatter
{
    /** @api */
    public function __construct(
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult>>,ExceptionMatchFormatter<TException,TResult>> */
        public readonly ContainerInterface $formatterRegistry,
        /** @var ?class-string<ExceptionMatchFormatter<TException,TResult>> */
        public readonly ?string $defaultFormatter = null,
    ) {
        if (null !== $e = $this->formatterIsNotRegistered($this->defaultFormatter)) {
            throw $e;
        }
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        $catch = $exceptionMatch->getNode();

        $formatterId = $catch->getFormatterId() ?? $this->defaultFormatter;

        if (null === $formatterId) {
            throw new LogicException('No ExceptionMatchFormatter provided and no default one configured.');
        }

        if (null !== $e = $this->formatterIsNotRegistered($formatterId)) {
            throw $e;
        }

        return $this->formatterRegistry->get($formatterId)->format($exceptionMatch);
    }

    /**
     * @param ?class-string<ExceptionMatchFormatter<covariant TException,mixed>> $formatterId
     *
     * @phpstan-assert-if-false ?class-string<ExceptionMatchFormatter<covariant TException,TResult>> $formatterId
     * @psalm-assert ?class-string<ExceptionMatchFormatter<covariant TException,TResult>> $formatterId
     *
     * @internal
     */
    public function formatterIsNotRegistered(?string $formatterId): ?UnregisteredExceptionMatchFormatterException
    {
        if (null === $formatterId) {
            return null;
        }

        /** @psalm-suppress ArgumentTypeCoercion - that's a fair catch: type must be narrowed */
        if ($this->formatterRegistry->has($formatterId)) {
            return null;
        }

        return new UnregisteredExceptionMatchFormatterException($formatterId);
    }
}
