<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use Closure;
use LogicException;

final class ExceptionMappingCompilerDecoratorTransformer implements ExceptionMappingCompilerTransformer
{
    /** @var ?Closure(ExceptionMappingCompilerNode):ExceptionMappingCompiler */
    private ?Closure $decorationCall = null;

    public function __construct(
        private readonly ExceptionMappingCompilerTransformer $transformer,
    ) {
    }

    public function visitDecorator(ExceptionMappingCompilerNode $decoratorNode): ExceptionMappingCompiler
    {
        if (null === $this->decorationCall) {
            throw new LogicException('No visit*() method was called before dispatchDecorated().');
        }

        return ($this->decorationCall)($decoratorNode);
    }

    public function visitObject(ExceptionMappingCompilerNode $objectNode): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->visitObject(...);

        return $this->transformer->visitObject($objectNode);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyNode): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->visitProperty(...);

        return $this->transformer->visitProperty($propertyNode);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyNode): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->visitCascadeProperty(...);

        return $this->transformer->visitCascadeProperty($cascadePropertyNode);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchNode): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->visitCatch(...);

        return $this->transformer->visitCatch($catchNode);
    }
}
