<?php

declare(strict_types=1);

use PhPhD\CodingStandard\ValueObject\Set\PhdSetList;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withSets([PhdSetList::ecs()->getPath()])
    ->withPaths([__DIR__.'/src', __DIR__.'/tests', __DIR__.'/upgrade'])
    ->withSkip([
        Symplify\CodingStandard\Fixer\ArrayNotation\ArrayListItemNewlineFixer::class => $shortArrayFiles = [
            __DIR__.'/**/services.php',
            __DIR__.'/**/*ServiceDefinition.php',
            __DIR__.'/**/*UnitTest.php', // service tags
            __DIR__.'/src/*/*ExceptionMappingCompiler.php', // Single-line PSR-3 log context
            __DIR__.'/**/ExceptionMappingCompilerDecorator.php', // $this->cloneWith(['compiler' => $compiler])
            __DIR__.'/**/ViolationsEmbeddedExceptionFormatter.php', // $pluralArgument = ['%count%' => $plural]
        ],
        Symplify\CodingStandard\Fixer\ArrayNotation\ArrayOpenerAndCloserNewlineFixer::class => $shortArrayFiles,
        // Wrapper '>' stays apart: '<'.$innerId.'>'.'>'
        PhpCsFixer\Fixer\Operator\NoUselessConcatOperatorFixer::class => [
            __DIR__.'/**/services.php',
        ],
    ]);
