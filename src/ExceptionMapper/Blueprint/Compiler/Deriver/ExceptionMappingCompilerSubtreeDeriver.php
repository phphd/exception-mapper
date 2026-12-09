<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver;

use BadMethodCallException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;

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
    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): never
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    private function badMethodCallException(string $methodName): BadMethodCallException
    {
        return new BadMethodCallException(sprintf('%s() method should not have been called on %s class.', $methodName, static::class));
    }
}
