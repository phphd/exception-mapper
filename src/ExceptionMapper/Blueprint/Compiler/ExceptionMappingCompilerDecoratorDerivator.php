<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use Closure;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\ExceptionMappingCompilerDerivator;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Derivator\Node\ExceptionMappingCompilerDecoratorNode;

final class ExceptionMappingCompilerDecoratorDerivator implements ExceptionMappingCompilerDerivator
{
    /** @var ?Closure(ExceptionMappingCompilerNode):ExceptionMappingCompiler */
    private ?Closure $decorationCall = null;

    public function __construct(
        private readonly ExceptionMappingCompilerDerivator $transformer,
    ) {
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $decoratorNode): ExceptionMappingCompiler
    {
        if (null === $this->decorationCall) {
            throw new LogicException('No visit*() method was called before dispatchDecorated().');
        }

//        return ($this->decorationCall)($decoratorNode); // fixme: prepare it for async usage
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->transformer->visitObject(...);

        return $this->transformer->visitObject($objectCompiler);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->transformer->visitProperty(...);

        return $this->transformer->visitProperty($propertyCompiler);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->transformer->visitCascadeProperty(...);

        return $this->transformer->visitCascadeProperty($cascadePropertyCompiler);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->transformer->visitCatch(...);

        return $this->transformer->visitCatch($catchCompiler);
    }
}
