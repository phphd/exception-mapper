<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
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
final class ExceptionMatchNormalizingFormatter implements ExceptionMatchNormalizedFormatter
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatchFormatter<TException,TResult> */
        private readonly ExceptionMatchFormatter $formatter,
        /** @var ContainerInterface<class-string<ExceptionMatchFormat<TResult>>,ExceptionMatchFormatServices> */
        private readonly ContainerInterface $servicesContainer,
    ) {
        // validate that $this->formatter->format() method's declared return type is in $servicesContainer or nullable
    }

    /** @return TResult */
    public function format(ExceptionMatch $exceptionMatch): mixed
    {
        /** @var ExceptionMatchFormat<TResult,ExceptionMatchFormatServices>|TResult $format */
        $format = $this->formatter->format($exceptionMatch);

        if (!$format instanceof ExceptionMatchFormat) {
            return $format;
        }

        /** @psalm-suppress PossiblyNullArgument - services are optional */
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
