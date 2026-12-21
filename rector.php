<?php

declare(strict_types=1);

use PhPhD\CodingStandard\ValueObject\Set\PhdSetList;
use Rector\CodeQuality\Rector\Attribute\ExplicitAttributeNamedArgsRector;
use Rector\CodeQuality\Rector\CallLike\AddNameToNullArgumentRector;
use Rector\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\Class_\RemoveParentDelegatingClassMethodRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPromotedPropertyRector;
use Rector\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector;
use Rector\DeadCode\Rector\Property\RemoveUnusedPrivatePropertyRector;
use Rector\Php55\Rector\String_\StringClassNameToClassConstantRector;
use Rector\Php73\Rector\ConstFetch\SensitiveConstantNameRector;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use Rector\Php81\Rector\Array_\ArrayToFirstClassCallableRector;
use Rector\Php81\Rector\Property\ReadOnlyPropertyRector;
use Rector\Symfony\Configs\Rector\Closure\FromServicePublicToDefaultsPublicRector;
use Rector\TypeDeclarationDocblocks\Rector\Class_\AddParamTypeToRefactorMethodRector;
use Rector\TypeDeclarationDocblocks\Rector\Property\MergePhpstanDocTagIntoNativeRector;

return RectorConfig::configure()
    ->withPaths([__DIR__.'/src', __DIR__.'/tests', __DIR__.'/upgrade'])
    ->withSets([PhdSetList::rector()->getPath()])
    ->withSkip([
        MergePhpstanDocTagIntoNativeRector::class, // spoils static analysis
        FromServicePublicToDefaultsPublicRector::class,
        ArrayToFirstClassCallableRector::class => [
            __DIR__.'/src/*/services.php',
            __DIR__.'/src/*/*CompilerPass.php',
        ],
        ClassPropertyAssignToConstructorPromotionRector::class => [
            __DIR__.'/'.'src/ExceptionMapper/Object/Property/Catch_/Match/ExceptionReciprocal.php',
            __DIR__.'/'.'src/ExceptionMapper/Object/Property/Catch_/Match/Formatter/Qualified/Symfony/Validator/Violation/Violation.php', // message: names the argument, $transcriber its role
        ],
        IssetOnPropertyObjectToPropertyExistsRector::class => [
            __DIR__.'/'.'src/ExceptionMapper/Object/Property/Catch_/Match/Condition/TraceOrigin/ExceptionTraceOriginMatchCondition.php',
        ],
        RemoveParentDelegatingClassMethodRector::class => [
            __DIR__.'/'.'src/ExceptionMapper/Object/Property/Catch_/Match/Port/Symfony/Validator/Middleware/Messenger/Exception/ExceptionalValidationFailedMessengerException.php',
        ],
        AddNameToNullArgumentRector::class => [
            __DIR__.'/'.'src/ExceptionMapper/Connector/Symfony/PhdExceptionMapperExtension.php',
        ],
        ...array_merge_recursive(
            upgradeExclusions(),
            stubExclusions(),
            testExclusions(),
        ),
    ]);

function upgradeExclusions(): array
{
    return array_fill_keys([
        StringClassNameToClassConstantRector::class,
        ReduceAlwaysFalseIfOrRector::class,
        AddParamTypeToRefactorMethodRector::class, // @param narrowing is contrary to static analysis
    ], [
        __DIR__.'/src/*/upgrade/*',
    ]);
}

function stubExclusions(): array
{
    return array_fill_keys([
        RemoveUnusedPrivatePropertyRector::class,
        RemoveUnusedPromotedPropertyRector::class,
        ReadOnlyPropertyRector::class,
        ExplicitAttributeNamedArgsRector::class,
        SensitiveConstantNameRector::class,
    ], [__DIR__.'/*/Stub/*']);
}

function testExclusions(): array
{
    return array_fill_keys([
        ExplicitAttributeNamedArgsRector::class,
    ], [__DIR__.'/*Test.php']);
}
