<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format;

/**
 * @api
 *
 * @template-covariant TResult of mixed
 *
 * @template-contravariant TServices of ExceptionMatchFormatServices = never
 */
interface ExceptionMatchFormat
{
    /**
     * @param TServices $services
     *
     * @return TResult
     */
    public function __invoke(ExceptionMatchFormatServices $services): mixed;
}
