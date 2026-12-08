<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler;

use Closure;
use LogicException;

final class ExceptionMappingCompilerDecoratorTransformer implements ExceptionMappingCompilerTransformer
{
    /** @var ?Closure(ExceptionMappingCompiler):ExceptionMappingCompiler */
    private ?Closure $decorationCall = null;

    public function __construct(
        private readonly ExceptionMappingCompilerTransformer $transformer,
    ) {
    }

    public function visitDecorator(ExceptionMappingCompiler $compiler): ExceptionMappingCompiler
    {
        if (null === $this->decorationCall) {
            throw new LogicException('No visit*() method was called before dispatchDecorated().');
        }

        return ($this->decorationCall)($compiler);
    }

    public function visitObject(
        ExceptionMappingCompiler $objectCompiler,
        ?ExceptionMappingCompiler $innerObjectCompiler = null
    ): ExceptionMappingCompiler {
        $this->decorationCall = $this->visitObject(...);

        return $this->transformer->visitObject($objectCompiler, $innerObjectCompiler);
    }

    public function visitProperty(
        ExceptionMappingCompiler $propertyCompiler,
        ?ExceptionMappingCompiler $innerPropertyCompiler = null
    ): ExceptionMappingCompiler {
        $this->decorationCall = $this->visitProperty(...);

        return $this->transformer->visitProperty($propertyCompiler, $innerPropertyCompiler);
    }

    public function visitCascadeProperty(
        ExceptionMappingCompiler $cascadePropertyCompiler,
        ?ExceptionMappingCompiler $innerCascadePropertyCompiler = null
    ): ExceptionMappingCompiler {
        $this->decorationCall = $this->visitCascadeProperty(...);

        return $this->transformer->visitCascadeProperty($cascadePropertyCompiler, $innerCascadePropertyCompiler);
    }

    public function visitCatch(ExceptionMappingCompiler $catchCompiler, ?ExceptionMappingCompiler $innerCatchCompiler = null): ExceptionMappingCompiler
    {
        $this->decorationCall = $this->visitCatch(...);

        return $this->transformer->visitCatch($catchCompiler, $innerCatchCompiler);
    }
}
