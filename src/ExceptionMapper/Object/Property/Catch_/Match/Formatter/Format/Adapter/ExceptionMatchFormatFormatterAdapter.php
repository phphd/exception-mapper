<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Adapter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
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
final class ExceptionMatchFormatFormatterAdapter implements ExceptionMatchFormatter
{
    /** @api */
    public function __construct(
        /** @var ExceptionMatchFormatFormatter<TException,TResult>|ExceptionMatchFormatter<TException,TResult> */
        private readonly ExceptionMatchFormatFormatter|ExceptionMatchFormatter $formatter,
        /** @var ContainerInterface<class-string<ExceptionMatchFormat<TResult>>,ExceptionMatchFormatServices> */
        private readonly ContainerInterface $servicesContainer,
    ) {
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
