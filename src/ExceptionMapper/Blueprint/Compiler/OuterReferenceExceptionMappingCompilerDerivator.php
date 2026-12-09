<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

final class OuterReferenceExceptionMappingCompilerDerivator implements ExceptionMappingCompilerDerivator
{
    public function __construct(
        private ExceptionMappingCompilerDerivator $transformer,
    ) {
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {


        throw new \BadMethodCallException('Not implemented visitObject() method');
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitProperty() method');
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCascadeProperty() method');
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        throw new \BadMethodCallException('Not implemented visitCatch() method');
    }
}
