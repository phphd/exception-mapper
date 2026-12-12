<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver;

use BadMethodCallException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Handle\ExceptionMappingCompilerHandle;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

use function sprintf;

/**
 * @internal
 *
 * @codeCoverageIgnore - never called: guards against unexpected handle
 */
abstract class ExceptionMappingCompilerSubtreeDeriver implements ExceptionMappingCompilerDeriver
{
    public function object(ExceptionMappingCompilerHandle $objectHandle): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function property(ExceptionMappingCompilerHandle $propertyHandle): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function cascadeProperty(ExceptionMappingCompilerHandle $cascadePropertyHandle): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function catch(ExceptionMappingCompilerHandle $catchHandle): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    private function badMethodCallException(string $methodName): BadMethodCallException
    {
        return new BadMethodCallException(sprintf('%s() method should not have been called on %s class.', $methodName, static::class));
    }
}
