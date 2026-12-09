<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\Visitor;

use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerDecoratorNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingCompilerReferenceNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\Deriver\Node\ExceptionMappingTargetCompilerNode;
use PhPhD\ExceptionMapper\Blueprint\Compiler\ExceptionMappingCompiler;

/**
 * @internal
 *
 * @template-contravariant TCompiler of ExceptionMappingCompiler
 * @template-covariant TResultCompiler of ExceptionMappingCompiler
 */
interface ExceptionMappingCompilerNodeVisitor
{
    /**
     * @param ExceptionMappingCompilerReferenceNode<TCompiler> $compilerReference
     *
     * @return TResultCompiler
     */
    public function visitReference(ExceptionMappingCompilerReferenceNode $compilerReference): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingCompilerDecoratorNode<TCompiler> $compilerDecorator
     *
     * @return TResultCompiler
     */
    public function visitDecorator(ExceptionMappingCompilerDecoratorNode $compilerDecorator): ExceptionMappingCompiler;

    /**
     * @param ExceptionMappingTargetCompilerNode<TCompiler> $targetCompiler
     *
     * @return TResultCompiler
     */
    public function visitTarget(ExceptionMappingTargetCompilerNode $targetCompiler): ExceptionMappingCompiler;
}
