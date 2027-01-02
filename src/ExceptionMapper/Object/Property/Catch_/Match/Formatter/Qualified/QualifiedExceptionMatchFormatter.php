<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter\ExceptionMatchTargetFormatterAdapter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Exception\ExceptionMatchFormatterDoesNotTakeExceptionTypeException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Exception\UnregisteredExceptionMatchFormatterException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterGenericClassNameIntersection;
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
        /** @var class-string<TException> */
        public readonly string $exceptionClass,
        /** @var class-string<ExceptionMatchFormatter<covariant TException,TResult>> */
        public readonly string $formatterId,
        /** @var ExceptionMatchFormatter<TException,TResult> */
        private readonly ExceptionMatchFormatter $formatter,
    ) {
    }

    /**
     * @param class-string<TException> $exceptionClass
     * @param class-string<ExceptionMatchFormatter<covariant TException,TResult>> $formatterId
     * @param ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult>>,ExceptionMatchFormatter<TException,TResult>> $formatterRegistry
     * @param ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult>>,ExceptionMatchFormatterGenericClassNameIntersection> $formatterClassGenericNameRegistry
     * @param ContainerInterface<class-string<ExceptionMatchFormat<TResult>>,ExceptionMatchFormatServices> $servicesContainer
     */
    public static function qualify(
        string $exceptionClass,
        string $formatterId,
        ContainerInterface $formatterRegistry,
        ContainerInterface $formatterClassGenericNameRegistry,
        ContainerInterface $servicesContainer,
    ): self {
        if (!$formatterRegistry->has($formatterId)) {
            throw new UnregisteredExceptionMatchFormatterException($formatterId);
        }

        /** @var ExceptionMatchFormatterGenericClassNameIntersection $formatterClassGenericName */
        $formatterClassGenericName = $formatterClassGenericNameRegistry->get($formatterId);

        if (null !== $doesNotTakeException = $formatterClassGenericName->doesNotTakeException($exceptionClass)) {
            throw new ExceptionMatchFormatterDoesNotTakeExceptionTypeException($formatterId, $doesNotTakeException);
        }

        $formatter = $formatterRegistry->get($formatterId);

        if ($formatter instanceof ExceptionMatchFormatter) {
            // Call $format = $formatter->format($mockExceptionMatch)?

            $formatterClassGenericName->getResultType();


            $formatter = new ExceptionMatchTargetFormatterAdapter($formatter, $servicesContainer);
        }

        return new self($exceptionClass, $formatterId, $formatter);
    }

    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        return $this->formatter->format($exceptionMatch);
    }
}
