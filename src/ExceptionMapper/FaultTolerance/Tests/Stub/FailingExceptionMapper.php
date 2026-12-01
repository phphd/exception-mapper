<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\FaultTolerance\Tests\Stub;

use LogicException;
use PhPhD\ExceptionMapper\ExceptionMapper;
use Throwable;

/** @implements ExceptionMapper<never> */
final class FailingExceptionMapper implements ExceptionMapper
{
    public function map(Throwable $exception, object $object): never
    {
        throw new LogicException('The mapping has failed.');
    }
}
