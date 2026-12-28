<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Compiler;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchResultiveFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\QualifiedExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\ExceptionMatchFormatterGenericClassNameUnion;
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
        /** @var ContainerInterface<class-string<ExceptionMatchResultiveFormatter<covariant TException,TResult>>,ExceptionMatchResultiveFormatter<TException,TResult>> */
        private readonly ContainerInterface $exceptionFormatterRegistry,
        /** @var ContainerInterface<class-string<ExceptionMatchResultiveFormatter<covariant TException,TResult>>,ExceptionMatchFormatterGenericClassNameUnion> */
        private readonly ContainerInterface $formatterClassGenericNameRegistry,
    ) {
    }

    /**
     * @param Catch_<TException,TException,TResult> $catch
     *
     * @return ?ExceptionMatchResultiveFormatter<TException,TResult>
     */
    public function compile(Catch_ $catch): ?ExceptionMatchResultiveFormatter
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
     * @param class-string<ExceptionMatchResultiveFormatter<covariant TException,TResult>> $formatterId
     *
     * @return QualifiedExceptionMatchFormatter<TException,TResult>
     */
    public function qualify(string $formatterId): QualifiedExceptionMatchFormatter
    {
        return new QualifiedExceptionMatchFormatter($formatterId, $this->exceptionFormatterRegistry, $this->formatterClassGenericNameRegistry);
    }
}
