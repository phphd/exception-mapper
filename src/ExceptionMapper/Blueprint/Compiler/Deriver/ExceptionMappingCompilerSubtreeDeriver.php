<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/** @internal */
abstract class ExceptionMappingCompilerSubtreeDeriver implements ExceptionMappingCompilerDeriver
{
    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        throw $this->badMethodCallException(__FUNCTION__);
    }

    private function badMethodCallException(string $methodName): \BadMethodCallException
    {
        return new \BadMethodCallException(sprintf('%s() method should not have been called on %s class.', $methodName, static::class));
    }
}
