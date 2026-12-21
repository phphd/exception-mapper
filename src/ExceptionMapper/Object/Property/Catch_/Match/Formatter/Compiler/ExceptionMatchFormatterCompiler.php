<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Compiler;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\QualifiedExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterClassGenericNameUnion;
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
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>>,ExceptionMatchFormatter<TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>> */
        private readonly ContainerInterface $exceptionFormatterRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchFormatter<covariant TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>>,ExceptionMatchFormatterClassGenericNameUnion> */
        private readonly ContainerInterface $formatterClassGenericNameRegistry,
    ) {
    }

    /**
     * @param Catch_<TException,TException,TResult> $catch
     *
     * @return ?ExceptionMatchFormatter<TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>
     */
    public function compile(Catch_ $catch): ?ExceptionMatchFormatter
    {
        $formatter = $catch->getFormat();

        if (null === $formatter) {
            return null;
        }

        $formatterId = is_string($formatter) ? $formatter : $formatter::class;

        $qualifiedFormatter = $this->qualify($formatterId);

        if (null !== $e = $qualifiedFormatter->doesNotTakeExceptionType($catch->getExceptionClass())) {
            throw $e;
        }

        if (is_string($formatter)) {
            return $qualifiedFormatter;
        }

        return $formatter;
    }

    /**
     * @param class-string<ExceptionMatchFormatter<covariant TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>> $formatterId
     *
     * @return QualifiedExceptionMatchFormatter<TException,TResult|ExceptionMatchFormat<TResult,covariant ExceptionMatchFormatServices>>
     */
    public function qualify(string $formatterId): QualifiedExceptionMatchFormatter
    {
        return new QualifiedExceptionMatchFormatter($formatterId, $this->exceptionFormatterRegistry, $this->formatterClassGenericNameRegistry);
    }
}
