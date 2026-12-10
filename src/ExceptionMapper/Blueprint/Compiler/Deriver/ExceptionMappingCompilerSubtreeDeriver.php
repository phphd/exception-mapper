<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver;

use BadMethodCallException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;

use function sprintf;

/**
 * @internal
 *
 * @phpstan-require-implements ExceptionMappingCompilerDeriver
 *
 * @psalm-require-implements ExceptionMappingCompilerDeriver
 */
trait ExceptionMappingCompilerSubtreeDeriver
{
    public function object(ExceptionMappingCompilerHandle $objectHandle): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function catch(ExceptionMappingCompilerHandle $catchHandle): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    private function badMethodCallException(string $methodName): BadMethodCallException
    {
        return new BadMethodCallException(sprintf('%s() method should not have been called on %s class.', $methodName, static::class));
    }
}
