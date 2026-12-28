<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Compiler;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\QualifiedExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterGenericClassNameIntersection;
use Psr\Container\ContainerInterface;
use Throwable;

use function is_string;

/**
 * @internal
 *
 * @template TException of Throwable
 * @template TResult
 */
final class ExceptionMatchFormatterCompiler
{
    /** @api */
    public function __construct(
        /** @var ContainerInterface<class-string<ExceptionMatchNormalizedFormatter<covariant TException,TResult>>,ExceptionMatchNormalizedFormatter<TException,TResult>> */
        private readonly ContainerInterface $exceptionFormatterRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchNormalizedFormatter<covariant TException,TResult>>,ExceptionMatchFormatterGenericClassNameIntersection> */
        private readonly ContainerInterface $formatterClassGenericNameRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchFormat<TResult>>,ExceptionMatchFormatServices> */
        private readonly ContainerInterface $servicesContainer,
    ) {
    }

    /**
     * @param Catch_<TException,TException,TResult> $catch
     *
     * @return ?ExceptionMatchNormalizedFormatter<TException,TResult>
     */
    public function compile(Catch_ $catch): ?ExceptionMatchNormalizedFormatter
    {
        $formatter = $catch->getFormat();

        if (null === $formatter) {
            return null;
        }

        if (is_string($formatter)) {
            $formatter = $this->qualify($catch->getExceptionClass(), $formatter);
        } else {
            $this->qualify($catch->getExceptionClass(), $formatter::class);
        }

        return $formatter;
    }

    /**
     * @param class-string<TException> $exceptionClass
     * @param class-string<ExceptionMatchNormalizedFormatter<covariant TException,TResult>> $formatterId
     *
     * @return QualifiedExceptionMatchFormatter<TException,TResult>
     */
    private function qualify(string $exceptionClass, string $formatterId): QualifiedExceptionMatchFormatter
    {
        return QualifiedExceptionMatchFormatter::qualify(
            $exceptionClass,
            $formatterId,
            $this->exceptionFormatterRegistry,
            $this->formatterClassGenericNameRegistry,
            $this->servicesContainer,
        );
    }
}
