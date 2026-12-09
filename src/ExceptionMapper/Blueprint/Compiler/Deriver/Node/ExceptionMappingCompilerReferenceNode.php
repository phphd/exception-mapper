<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\ExceptionMappingCompilerDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor\ExceptionMappingCompilerNodeDeriver;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * Compiler of another hierarchy that target refers to.
 *
 * @internal
 *
 * @template-covariant TCompiler of ExceptionMappingCompiler
 *
 * @implements ExceptionMappingCompilerNode<TCompiler>
 */
final class ExceptionMappingCompilerReferenceNode implements ExceptionMappingCompilerNode
{
    public function __construct(
        /** @var TCompiler */
        public readonly ExceptionMappingCompiler $referencedCompiler,
    ) {
    }

    public function deriveWith(ExceptionMappingCompilerNodeDeriver $visitor): ExceptionMappingCompiler
    {
        return $visitor->visitReference($this);
    }
}
