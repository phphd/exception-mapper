<?php

/** @noinspection PhpIllegalPsrClassPathInspection */

declare(strict_types=1);

namespace PhPhD;

use Throwable;

/**
 * @api
 *
 * @template-covariant T of mixed
 */
interface ExceptionMapper
{
    /** @return ?T */
    public function map(Throwable $exception, object $object): mixed;
}
