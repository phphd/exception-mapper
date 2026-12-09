<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use BadMethodCallException;
use Closure;
use LogicException;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerNode;

/** @internal */
final class ExceptionMappingCompilerDecoratorDeriver implements ExceptionMappingCompilerDeriver
{
    /** @var ?Closure(ExceptionMappingCompilerNode):ExceptionMappingCompiler */
    private ?Closure $decoratedCall = null;

    public function __construct(
        private readonly ExceptionMappingCompilerDeriver $transformer,
    ) {
    }

    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $decoratorNode): ExceptionMappingCompiler
    {
        if (null === $this->decoratedCall) {
            throw new LogicException('No visit*() method was called before dispatchDecorated().');
        }

//        return ($this->decoratedCall)($decoratorNode); // fixme: prepare it for async usage
    }

    public function deriveCompilerFrom(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        throw new BadMethodCallException(sprintf('%s() must not be called on the %s class.', __FUNCTION__, __CLASS__));
    }

    public function visitObject(ExceptionMappingCompilerNode $objectCompiler): ExceptionMappingCompiler
    {
        return ($this->decoratedCall = $this->transformer->visitObject(...))($objectCompiler);
    }

    public function visitProperty(ExceptionMappingCompilerNode $propertyCompiler): ExceptionMappingCompiler
    {
        return ($this->decoratedCall = $this->transformer->visitProperty(...))($propertyCompiler);
    }

    public function visitCascadeProperty(ExceptionMappingCompilerNode $cascadePropertyCompiler): ExceptionMappingCompiler
    {
        return ($this->decoratedCall = $this->transformer->visitCascadeProperty(...))($cascadePropertyCompiler);
    }

    public function visitCatch(ExceptionMappingCompilerNode $catchCompiler): ExceptionMappingCompiler
    {
        return ($this->decoratedCall = $this->transformer->visitCatch(...))($catchCompiler);
    }
}
