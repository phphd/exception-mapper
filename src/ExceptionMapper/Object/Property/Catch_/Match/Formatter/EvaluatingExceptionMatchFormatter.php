<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use Psr\Container\ContainerInterface;
use Throwable;

/**
 * @internal
 *
 * @template TResult
 *
 * @implements ExceptionMatchFormatter<Throwable,TResult>
 */
final class EvaluatingExceptionMatchFormatter implements ExceptionMatchFormatter
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatchResultiveFormatter<Throwable,TResult> */
        private readonly ExceptionMatchResultiveFormatter $formatter,
        /** @var ContainerInterface<class-string<ExceptionMatchFormat<TResult>>,ExceptionMatchFormatServices> */
        private readonly ContainerInterface $servicesContainer,
    ) {
    }

    /** @return TResult */
    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        /** @var TResult|ExceptionMatchFormat<TResult,ExceptionMatchFormatServices> $format */
        $format = $this->formatter->format($exceptionMatch);

        if (!$format instanceof ExceptionMatchFormat) {
            return $format;
        }

        /** @psalm-suppress PossiblyNullArgument - $services is optional */
        return $format->__invoke($this->getServices($format)); // @phpstan-ignore argument.type
    }

    /** @param ExceptionMatchFormat<TResult> $format */
    private function getServices(ExceptionMatchFormat $format): ?ExceptionMatchFormatServices
    {
        if (!$this->servicesContainer->has($format::class)) {
            return null;
        }

        return $this->servicesContainer->get($format::class);
    }
}
